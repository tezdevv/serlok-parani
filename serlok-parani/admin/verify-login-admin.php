
<?php
session_start();
require_once "../config/connect.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../admin/admin-login.html");
    exit;
}

$username = $_POST["username"] ?? "";
$email = $_POST["email"] ?? "";
$password = $_POST["password"] ?? "";

$stmt = $conn->prepare(
    "SELECT id_client, username, email, password
     FROM client
     WHERE username = ?
       AND email = ?
     LIMIT 1"
);

$stmt->bind_param("ss", $username, $email);
$stmt->execute();

$admin = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (
    $admin &&
    $admin["username"] === "adminzau114" &&
    $admin["email"] === "adminzau114@gmail.com" &&
    password_verify($password, $admin["password"])
) {
    session_regenerate_id(true);

    $_SESSION["id_admin"] = $admin["id_client"];
    $_SESSION["role"] = "admin";

    header("Location: ../admin/admin.php");
    exit;
}

header("Location: ../admin/admin-login.html?error=login");
exit;
?>
