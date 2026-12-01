
<?php
session_start();
require_once "../config/connect.php";

header("Content-Type: application/json; charset=UTF-8");

if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "owner") {
    http_response_code(403);

    echo json_encode([
        "success" => false,
        "message" => "Akses ditolak. Silakan login sebagai owner."
    ]);
    exit;
}

try {
    $query = "
        SELECT id_client, username, status, posisis
        FROM client
        WHERE status = 'need'
        ORDER BY id_client DESC
    ";

    $result = $conn->query($query);

    $clients = [];

    while ($row = $result->fetch_assoc()) {
        $clients[] = $row;
    }

    echo json_encode([
        "success" => true,
        "clients" => $clients
    ]);

} catch (Exception $e) {
    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Terjadi kesalahan saat mengambil data client."
    ]);
}
