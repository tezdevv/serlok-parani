
<?php
session_start();
require_once "../config/connect.php";

if (
    !isset($_SESSION["id_admin"]) ||
    ($_SESSION["role"] ?? "") !== "admin"
) {
    exit("Akses ditolak.");
}

$action = $_POST["action"] ?? "";
$id = (int)($_POST["id"] ?? 0);

try {

    if ($action === "reset") {

        $conn->begin_transaction();

        $conn->query(
            "UPDATE client
             SET status = 'complete',
                 id_owner_aktif = 0,
                 posisi = '',
                 konfirmasi_kedatangan = 0
             WHERE username != 'adminzau114'"
        );

        $conn->query(
            "UPDATE owner SET status = 'netral'"
        );

        $conn->commit();

    } elseif ($action === "reset_client" && $id > 0) {

        $stmt = $conn->prepare(
            "UPDATE client
             SET status = 'complete',
                 id_owner_aktif = 0,
                 posisi = '',
                 konfirmasi_kedatangan = 0
             WHERE id_client = ?
             AND username != 'adminzau114'"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();

    } elseif ($action === "reset_owner" && $id > 0) {

        $stmt = $conn->prepare(
            "UPDATE owner SET status = 'netral'
             WHERE id_owner = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();

    } elseif ($action === "delete_client" && $id > 0) {

        $stmt = $conn->prepare(
            "DELETE FROM client
             WHERE id_client = ?
             AND username != 'adminzau114'"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();

    } elseif ($action === "delete_owner" && $id > 0) {

        $stmt = $conn->prepare(
            "DELETE FROM owner WHERE id_owner = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();

    }

    header("Location: admin.php");
    exit;

} catch (Throwable $e) {
    $conn->rollback();
    error_log($e->getMessage());
    exit("Operasi gagal: " . htmlspecialchars($e->getMessage()));
}
?>
