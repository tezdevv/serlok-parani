
<?php
session_start();
require_once "../config/connect.php";

if (
    !isset($_SESSION["id_owner"]) ||
    ($_SESSION["owner_login"] ?? false) !== true
) {
    header("Location: ../owner/login-page-owner.html");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../owner/owner.php");
    exit;
}

$id_owner = (int) $_SESSION["id_owner"];
$id_rating = (int) ($_POST["id_rating"] ?? 0);
$rating = filter_var($_POST["rating"] ?? null, FILTER_VALIDATE_INT);

if ($rating === false || $rating < 1 || $rating > 5) {
    die("Rating tidak valid.");
}

try {
    $conn->begin_transaction();

    // Pastikan transaksi milik owner dan belum dinilai
    $stmt = $conn->prepare(
        "SELECT id_client
         FROM service_rating
         WHERE id_rating = ?
           AND id_owner = ?
           AND rating_owner IS NULL
         FOR UPDATE"
    );

    $stmt->bind_param("ii", $id_rating, $id_owner);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$data) {
        throw new Exception("Transaksi tidak ditemukan atau sudah dinilai.");
    }

    $id_client = (int) $data["id_client"];

    // Kunci data client
    $stmt = $conn->prepare(
        "SELECT rating, pesanan
         FROM client
         WHERE id_client = ?
         FOR UPDATE"
    );

    $stmt->bind_param("i", $id_client);
    $stmt->execute();
    $client = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$client) {
        throw new Exception("Client tidak ditemukan.");
    }

    // Rumus rating pilihan kita
    $rating_baru = ((float) $client["rating"] + $rating) / 2;

    $stmt = $conn->prepare(
        "UPDATE client
         SET rating = ?, pesanan = pesanan + 1
         WHERE id_client = ?"
    );

    $stmt->bind_param("di", $rating_baru, $id_client);
    $stmt->execute();
    $stmt->close();

    // Simpan rating transaksi
    $stmt = $conn->prepare(
        "UPDATE service_rating
         SET rating_owner = ?
         WHERE id_rating = ?
           AND rating_owner IS NULL"
    );

    $stmt->bind_param("ii", $rating, $id_rating);
    $stmt->execute();

    if ($stmt->affected_rows !== 1) {
        throw new Exception("Gagal menyimpan rating.");
    }

    $stmt->close();

    $conn->commit();

    header("Location: ../owner/owner.php?rating=success");
    exit;

} catch (Throwable $e) {
    $conn->rollback();
    error_log($e->getMessage());

    header("Location: ../owner/rating-owner.php?id_rating=" . $id_rating . "&error=failed");
    exit;
}
?>
