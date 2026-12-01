
<?php
session_start();
require_once "../config/connect.php";

header("Content-Type: application/json");

if (
    !isset($_SESSION["id_client"]) ||
    ($_SESSION["client_login"] ?? false) !== true
) {
    http_response_code(401);
    echo json_encode([
        "accepted" => false,
        "error" => "session_invalid"
    ]);
    exit;
}

$id_client = $_SESSION["id_client"];

$stmt = $conn->prepare(
    "SELECT status, id_owner_aktif
     FROM client
     WHERE id_client = ?
     LIMIT 1"
);

$stmt->bind_param("i", $id_client);
$stmt->execute();

$data = $stmt->get_result()->fetch_assoc();
$stmt->close();

$accepted = (
    $data &&
    $data["status"] === "solve" &&
    !empty($data["id_owner_aktif"])
);

echo json_encode([
    "accepted" => $accepted
]);
?>
