
<?php
session_start();
require_once "../config/connect.php";

if (
    !isset($_SESSION["id_client"]) ||
    ($_SESSION["client_login"] ?? false) !== true
) {
    header("Location: ../client/login-page-client.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../client/client.php");
    exit;
}

$id_client = (int) $_SESSION["id_client"];
$id_rating = (int) ($_POST["id_rating"] ?? 0);
$rating = filter_var($_POST["rating"] ?? null, FILTER_VALIDATE_INT);

if ($rating === false || $rating < 1 || $rating > 5) {
    die("Rating tidak valid.");
}

try {
    $conn->begin_transaction();

    // Pastikan transaksi milik client dan belum dinilai
    $stmt = $conn->prepare(
        "SELECT id_owner
         FROM service_rating
         WHERE id_rating = ?
           AND id_client = ?
           AND rating_client IS NULL
         FOR UPDATE"
    );

    $stmt->bind_param("ii", $id_rating, $id_client);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$data) {
        throw new Exception("Transaksi tidak ditemukan atau sudah dinilai.");
    }

    $id_owner = (int) $data["id_owner"];

    // Kunci data owner
    $stmt = $conn->prepare(
        "SELECT rating, pesanan
         FROM owner
         WHERE id_owner = ?
         FOR UPDATE"
    );

    $stmt->bind_param("i", $id_owner);
    $stmt->execute();
    $owner = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$owner) {
        throw new Exception("Owner tidak ditemukan.");
    }

    // Rumus rating pilihan kita
    $rating_baru = ((float) $owner["rating"] + $rating) / 2;

    $stmt = $conn->prepare(
        "UPDATE owner
         SET rating = ?, pesanan = pesanan + 1
         WHERE id_owner = ?"
    );

    $stmt->bind_param("di", $rating_baru, $id_owner);
    $stmt->execute();
    $stmt->close();

    // Simpan rating transaksi
    $stmt = $conn->prepare(
        "UPDATE service_rating
         SET rating_client = ?
         WHERE id_rating = ?
           AND rating_client IS NULL"
    );

    $stmt->bind_param("ii", $rating, $id_rating);
    $stmt->execute();

    if ($stmt->affected_rows !== 1) {
        throw new Exception("Gagal menyimpan rating.");
    }

    $stmt->close();

    $conn->commit();

    header("Location: ../client/client.php?rating=success");
    exit;

} catch (Throwable $e) {
    $conn->rollback();
    error_log($e->getMessage());

    header("Location: ../client/rating-client.php?id_rating=" . $id_rating . "&error=failed");
    exit;
}
?>
