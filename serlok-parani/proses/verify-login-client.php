
<?php
session_start();
require_once "../config/connect.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../client/login-page-client.php");
    exit;
}

$email = $_POST["email"] ?? "";
$password = $_POST["password"] ?? "";

$stmt = $conn->prepare(
    "SELECT id_client, username, email, password
     FROM client
     WHERE email = ?
     LIMIT 1"
);

$stmt->bind_param("s", $email);
$stmt->execute();

$client = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($client && password_verify($password, $client["password"])) {

    // Login admin tetap dipisahkan
    if (
        $client["username"] === "adminzau114" &&
        $client["email"] === "adminzau114@gmail.com"
    ) {
        session_regenerate_id(true);
        $_SESSION["id_admin"] = $client["id_client"];
        $_SESSION["admin_login"] = true;

        header("Location: ../admin/admin.php");
        exit;
    }

    $_SESSION["id_client"] = $client["id_client"];
    $_SESSION["client_login"] = true;
    $_SESSION["username"] = $client["username"];

    header("Location: ../client/client.php");
    exit;
}

header("Location: ../client/login-page-client.php?error=login");
exit;
?>
