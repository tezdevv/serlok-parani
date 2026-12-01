
<?php
session_start();
require_once "../config/connect.php";

if (
    !isset($_SESSION["id_admin"]) ||
    ($_SESSION["role"] ?? "") !== "admin"
) {
    header("Location: admin-login.html");
    exit;
}

$clients = $conn->query(
    "SELECT id_client, username, email, status
     FROM client
     WHERE username != 'adminzau114'
     ORDER BY id_client DESC"
);

$owners = $conn->query(
    "SELECT id_owner, nama_bengkel, nama_pemilik, email, status
     FROM owner
     ORDER BY id_owner DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Serlok Parani</title>

<style>
* {
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    margin: 0;
    padding: 30px 6%;
    background: #f4f4f4;
    color: #222;
}

header {
    background: #000;
    color: white;
    padding: 20px 25px;
    border-radius: 12px;
    margin-bottom: 25px;
}

header span {
    color: #ff2525;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    margin-bottom: 25px;
    box-shadow: 0 4px 15px rgba(0,0,0,.05);
    overflow-x: auto;
}

h2 {
    margin-top: 0;
    color: #8a1e1e;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 750px;
}

th, td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
    text-align: left;
    font-size: 14px;
}

th {
    background: #f8eaea;
}

button {
    padding: 8px 12px;
    border: none;
    border-radius: 6px;
    color: white;
    cursor: pointer;
    margin: 2px;
}

.reset {
    background: #2563eb;
}

.delete {
    background: #d81d1d;
}

.logout {
    display: inline-block;
    padding: 10px 18px;
    background: #000;
    color: white;
    text-decoration: none;
    border-radius: 7px;
}

.status {
    font-weight: bold;
}
</style>
</head>

<body>

<header>
    <h1>SERLOK <span>PARANI.</span> ADMIN</h1>
    <p>Dashboard Administrator</p>
</header>

<div class="card">
    <h2>Reset Seluruh State</h2>
    <p>Mengembalikan semua client dan owner ke kondisi awal.</p>

    <form action="admin-action.php" method="POST"
          onsubmit="return confirm('Yakin reset seluruh state?')">
        <input type="hidden" name="action" value="reset">
        <button class="reset" type="submit">Reset All</button>
    </form>
</div>

<div class="card">
    <h2>Data Client</h2>

    <table>
        <tr>
            <th>ID Client</th>
            <th>Username</th>
            <th>Email</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php while ($c = $clients->fetch_assoc()): ?>
        <tr>
            <td><?= (int)$c["id_client"] ?></td>
            <td><?= htmlspecialchars($c["username"]) ?></td>
            <td><?= htmlspecialchars($c["email"]) ?></td>
            <td class="status"><?= htmlspecialchars($c["status"]) ?></td>

            <td>
                <form action="admin-action.php" method="POST" style="display:inline"
                      onsubmit="return confirm('Reset client ID <?= (int)$c["id_client"] ?>?')">
                    <input type="hidden" name="action" value="reset_client">
                    <input type="hidden" name="id" value="<?= (int)$c["id_client"] ?>">
                    <button class="reset" type="submit">Reset</button>
                </form>

                <form action="admin-action.php" method="POST" style="display:inline"
                      onsubmit="return confirm('Hapus client ID <?= (int)$c["id_client"] ?>?')">
                    <input type="hidden" name="action" value="delete_client">
                    <input type="hidden" name="id" value="<?= (int)$c["id_client"] ?>">
                    <button class="delete" type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<div class="card">
    <h2>Data Owner</h2>

    <table>
        <tr>
            <th>ID Owner</th>
            <th>Nama Bengkel</th>
            <th>Nama Pemilik</th>
            <th>Email</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php while ($o = $owners->fetch_assoc()): ?>
        <tr>
            <td><?= (int)$o["id_owner"] ?></td>
            <td><?= htmlspecialchars($o["nama_bengkel"]) ?></td>
            <td><?= htmlspecialchars($o["nama_pemilik"]) ?></td>
            <td><?= htmlspecialchars($o["email"]) ?></td>
            <td class="status"><?= htmlspecialchars($o["status"]) ?></td>

            <td>
                <form action="admin-action.php" method="POST" style="display:inline"
                      onsubmit="return confirm('Reset owner ID <?= (int)$o["id_owner"] ?>?')">
                    <input type="hidden" name="action" value="reset_owner">
                    <input type="hidden" name="id" value="<?= (int)$o["id_owner"] ?>">
                    <button class="reset" type="submit">Reset</button>
                </form>

                <form action="admin-action.php" method="POST" style="display:inline"
                      onsubmit="return confirm('Hapus owner ID <?= (int)$o["id_owner"] ?>?')">
                    <input type="hidden" name="action" value="delete_owner">
                    <input type="hidden" name="id" value="<?= (int)$o["id_owner"] ?>">
                    <button class="delete" type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<a href="logout-admin.php" class="logout">Logout Admin</a>

</body>
</html>
