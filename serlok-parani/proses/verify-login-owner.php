
<?php
session_start();
require_once "../config/connect.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../owner/login-page-owner.html");
    exit;
}

$email = $_POST["email"] ?? "";
$password = $_POST["password"] ?? "";

$stmt = $conn->prepare(
    "SELECT id_owner, nama_bengkel, nama_pemilik, email, password
     FROM owner
     WHERE email = ?
     LIMIT 1"
);

$stmt->bind_param("s", $email);
$stmt->execute();

$owner = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($owner && password_verify($password, $owner["password"])) {

    $_SESSION["id_owner"] = $owner["id_owner"];
    $_SESSION["owner_login"] = true;

    header("Location: ../owner/owner.php");
    exit;
}

header("Location: ../owner/login-page-owner.html?error=login");
exit;
?>
