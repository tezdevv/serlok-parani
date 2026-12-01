
<?php
session_start();
require_once "../config/connect.php";

header("Content-Type: application/json");

if (
    !isset($_SESSION["id_client"]) ||
    ($_SESSION["client_login"] ?? false) !== true
) {
    http_response_code(401);
    echo json_encode(["pending" => false]);
    exit;
}

$id_client = (int) $_SESSION["id_client"];

$stmt = $conn->prepare(
    "SELECT id_rating
     FROM service_rating
     WHERE id_client = ?
       AND rating_client IS NULL
     ORDER BY id_rating DESC
     LIMIT 1"
);

$stmt->bind_param("i", $id_client);
$stmt->execute();

$rating = $stmt->get_result()->fetch_assoc();
$stmt->close();

echo json_encode([
    "pending" => $rating !== null,
    "id_rating" => $rating ? (int) $rating["id_rating"] : null
]);
?>
