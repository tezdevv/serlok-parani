
<?php
session_start();
require_once "../config/connect.php";

if (
    !isset($_SESSION["id_client"]) ||
    ($_SESSION["client_login"] ?? false) !== true
) {
    header("Location: login-page-client.php");
    exit;
}

$id_client = $_SESSION["id_client"];

$stmt = $conn->prepare(
    "UPDATE client
     SET konfirmasi_kedatangan = 1
     WHERE id_client = ?
       AND status = 'solve'
       AND id_owner_aktif IS NOT NULL
       AND konfirmasi_kedatangan = 0"
);

$stmt->bind_param("i", $id_client);
$stmt->execute();
$stmt->close();

header("Location: ../client/solve-client.php");
exit;
?>
