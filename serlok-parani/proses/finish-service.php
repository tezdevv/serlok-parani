
<?php
session_start();
require_once "../config/connect.php";

// Periksa login owner
if (
    !isset($_SESSION["id_owner"]) ||
    ($_SESSION["owner_login"] ?? false) !== true
) {
    header("Location: ../owner/login-page-owner.html");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../owner/working-owner.php");
    exit;
}

$id_owner = (int) $_SESSION["id_owner"];

try {
    $conn->begin_transaction();

    // 1. Ambil client yang sedang ditangani owner
    $stmt = $conn->prepare(
        "SELECT id_client
         FROM client
         WHERE id_owner_aktif = ?
           AND status = 'solve'
           AND konfirmasi_kedatangan = 1
         LIMIT 1"
    );

    $stmt->bind_param("i", $id_owner);
    $stmt->execute();

    $client = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$client) {
        throw new Exception("Client belum mengonfirmasi kedatangan.");
    }

    $id_client = (int) $client["id_client"];

    // 2. Buat riwayat transaksi untuk penilaian dua arah
    $stmt = $conn->prepare(
        "INSERT INTO service_rating (id_client, id_owner)
         VALUES (?, ?)"
    );

    $stmt->bind_param("ii", $id_client, $id_owner);
    $stmt->execute();

    $id_rating = $conn->insert_id;
    $stmt->close();

    // 3. Reset status client
    $stmt = $conn->prepare(
        "UPDATE client
         SET status = 'complete',
             id_owner_aktif = 0,
             posisi = '',
             konfirmasi_kedatangan = 0
         WHERE id_client = ?
           AND id_owner_aktif = ?
           AND status = 'solve'
           AND konfirmasi_kedatangan = 1"
    );

    $stmt->bind_param("ii", $id_client, $id_owner);
    $stmt->execute();

    if ($stmt->affected_rows !== 1) {
        throw new Exception("Gagal memperbarui data client.");
    }

    $stmt->close();

    // 4. Reset status owner
    $stmt = $conn->prepare(
        "UPDATE owner
         SET status = 'netral'
         WHERE id_owner = ?
           AND status = 'working'"
    );

    $stmt->bind_param("i", $id_owner);
    $stmt->execute();

    if ($stmt->affected_rows !== 1) {
        throw new Exception("Gagal mengembalikan status owner.");
    }

    $stmt->close();

    // 5. Simpan semua perubahan
    $conn->commit();

    // Owner langsung menuju halaman penilaian
    header("Location: ../owner/rating-owner.php?id_rating=" . $id_rating);
    exit;

} catch (Throwable $e) {
    $conn->rollback();

    error_log($e->getMessage());

    header("Location: ../owner/working-owner.php?service=failed");
    exit;
}
?>
