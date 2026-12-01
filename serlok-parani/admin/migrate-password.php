
<?php
require_once "../config/connect.php";

function migratePassword($conn, $table, $idColumn) {

    // Ambil semua password
    $query = "SELECT $idColumn, password FROM $table";
    $result = $conn->query($query);

    $stmt = $conn->prepare(
        "UPDATE $table SET password = ? WHERE $idColumn = ?"
    );

    $jumlah = 0;

    while ($row = $result->fetch_assoc()) {

        $password = $row["password"];

        // Lewati password yang sudah berupa hash
        if (password_get_info($password)["algo"] !== null) {
            continue;
        }

        // Hash password lama
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $id = $row[$idColumn];

        $stmt->bind_param("si", $hashed, $id);
        $stmt->execute();

        $jumlah++;
    }

    $stmt->close();

    return $jumlah;
}

try {
    $conn->begin_transaction();

    $clientCount = migratePassword(
        $conn,
        "client",
        "id_client"
    );

    $ownerCount = migratePassword(
        $conn,
        "owner",
        "id_owner"
    );

    $conn->commit();

    echo "Migrasi berhasil!<br>";
    echo "Client diubah: $clientCount<br>";
    echo "Owner diubah: $ownerCount<br>";

} catch (Throwable $e) {

    $conn->rollback();

    echo "Migrasi gagal: " . htmlspecialchars($e->getMessage());
}
?>
