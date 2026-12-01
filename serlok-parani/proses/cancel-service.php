
<?php
session_start();
require_once "../config/connect.php";

// Pastikan client sudah login
if (
    !isset($_SESSION["id_client"]) ||
    ($_SESSION["role"] ?? "") !== "client"
) {
    header("Location: ../client/login-page-client.php");
    exit;
}

$id_client = $_SESSION["id_client"];

// Batalkan hanya jika status masih need
$stmt = $conn->prepare(
    "UPDATE client
     SET status = 'complete', posisi = NULL
     WHERE id_client = ? AND status = 'need'"
);

$stmt->bind_param("i", $id_client);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    header("Location: ../client/client.php?cancel=success");
} else {
    header("Location: ../client/client.php?cancel=failed");
}

$stmt->close();
exit;
?>
