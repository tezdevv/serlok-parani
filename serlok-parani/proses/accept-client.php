
<?php
session_start();
require_once "../config/connect.php";

// Pastikan yang menerima adalah owner yang sudah login
if (
    !isset($_SESSION["id_owner"]) ||
    ($_SESSION["owner_login"] ?? false) !== true
) {
    header("Location: login-page-owner.html");
    exit;
}

$id_client = $_POST["id_client"] ?? "";
$id_owner = $_SESSION["id_owner"];

if (!is_numeric($id_client) || (int)$id_client <= 0) {
    exit("ID client tidak valid.");
}

$id_client = (int)$id_client;

try {
    $conn->begin_transaction();

    // 1. Tandai client sebagai solve dan hubungkan dengan owner
    $stmt = $conn->prepare(
        "UPDATE client
         SET status = 'solve',
             id_owner_aktif = ?
         WHERE id_client = ?
         AND status = 'need'"
    );

    $stmt->bind_param("ii", $id_owner, $id_client);
    $stmt->execute();

    if ($stmt->affected_rows !== 1) {
        throw new Exception("Client sudah diterima atau dibatalkan.");
    }

    $stmt->close();

    // 2. Ubah status owner menjadi working
    $stmt = $conn->prepare(
        "UPDATE owner
         SET status = 'working'
         WHERE id_owner = ?
         AND status = 'netral'"
    );

    $stmt->bind_param("i", $id_owner);
    $stmt->execute();

    if ($stmt->affected_rows !== 1) {
        throw new Exception("Owner sedang menangani pekerjaan lain.");
    }

    $stmt->close();

    // 3. Simpan kedua perubahan
    $conn->commit();

    header("Location:../owner/working-owner.php?accept=success");
    exit;

} catch (Throwable $e) {
    $conn->rollback();

    error_log($e->getMessage());

    header("Location: ../owner/working-owner.php?accept=failed");
    exit;
}
?>
