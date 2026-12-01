

<?php
session_start();
require_once "../config/connect.php";

// Periksa login owner
if (
    !isset($_SESSION["id_owner"]) ||
    ($_SESSION["owner_login"] ?? false) !== true
) {
    header("Location: login-page-owner.html");
    exit;
}

$id_owner = $_SESSION["id_owner"];

// Ambil status owner
$stmt = $conn->prepare(
    "SELECT status FROM owner WHERE id_owner = ?"
);
$stmt->bind_param("i", $id_owner);
$stmt->execute();

$owner = $stmt->get_result()->fetch_assoc();
$ownerStatus = $owner["status"] ?? "";

$stmt->close();

// Ambil permintaan hanya jika owner netral
if ($ownerStatus === "netral") {
    $query = "SELECT
                id_client,
                username,
                status,
                posisi,
                rating,
                pesanan
            FROM client
            WHERE status = 'need'
            ORDER BY id_client DESC";

    $result = $conn->query($query);
} else {
    $result = false;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Owner - Serlok Parani</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7fc;
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* NAVBAR */
        nav {
            background-color: #000;
            color: white;
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        nav h2 {
            font-size: 24px;
            font-weight: bold;
        }

        nav span {
            color: #ff0000;
        }

        .client-rating {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #fff8e6;
            color: #e6a000;
            padding: 7px 11px;
            border-radius: 8px;
            font-weight: bold;
            font-size: 13px;
            white-space: nowrap;
        }

        .client-rating small {
            color: #777;
            font-weight: normal;
            font-size: 11px;
        }

        .logout-btn {
            background: none;
            color: white;
            border: none;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            cursor: pointer;
            transition: 0.3s;
        }

        .logout-btn:hover {
            color: #ff3333;
        }

        /* CONTENT */
        main {
            padding: 50px 8%;
            flex: 1;
        }

        .welcome {
            margin-bottom: 30px;
        }

        .welcome h1 {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .welcome h1 span {
            color: #d81d1d;
        }

        .welcome p {
            color: #64748b;
            font-size: 15px;
        }

        /* TABLE CARD */
        .table-card {
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .table-header {
            margin-bottom: 22px;
        }

        .table-header h2 {
            font-size: 20px;
            margin-bottom: 7px;
        }

        .table-header p {
            color: #64748b;
            font-size: 14px;
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        th {
            background: #202020;
            color: white;
            padding: 16px;
            text-align: left;
            font-size: 14px;
        }

        td {
            padding: 16px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
        }

        tbody tr:hover {
            background: #fff5f5;
        }

        .status {
            display: inline-block;
            background: #fff7ed;
            color: #d97706;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        /* BUTTON */
        .btn-terima {
            background: #d81d1d;
            color: white;
            border: none;
            padding: 9px 18px;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-terima:hover {
            background: #a91616;
            transform: translateY(-2px);
        }

        .empty {
            text-align: center;
            color: #64748b;
            padding: 30px;
        }

        /* FOOTER */
        footer {
            background: #2a0f0f;
            color: #cbd5e1;
            text-align: center;
            padding: 20px;
            font-size: 13px;
            margin-top: 40px;
        }

        /* RESPONSIVE */
        @media (max-width: 600px) {
            nav {
                padding: 18px 5%;
            }

            nav h2 {
                font-size: 20px;
            }

            main {
                padding: 35px 5%;
            }

            .welcome h1 {
                font-size: 26px;
            }

            .table-card {
                padding: 20px 15px;
            }
        }
    </style>
</head>

<body>

<nav>
    <h2>SERLOK <span>PARANI</span></h2>
    <a href="../logout.php" class="logout-btn">Logout</a>
</nav>

<main>

    <section class="welcome">
        <h1>
            Dashboard <span><?= htmlspecialchars($_SESSION["nama_bengkel"]) ?></span>
        </h1>
        <p>Kelola permintaan layanan service dari client.</p>
    </section>

    <section class="table-card">

        <div class="table-header">
            <h2>Permintaan Service</h2>
            <p>Daftar client yang sedang membutuhkan teknisi.</p>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Rating Client</th>
                        <th>Status</th>
                        <th>Posisi</th>
                    </tr>
                </thead>

                <tbody>

                  
                    <?php if ($ownerStatus !== "netral"): ?>

                        <tr>
                            <td colspan="4" class="empty">
                                Kamu sedang menangani permintaan service.
                            </td>
                        </tr>

                    <?php elseif ($result && $result->num_rows > 0): ?>

                        <?php while ($client = $result->fetch_assoc()): ?>

                            <tr>
                                <td>
                                    <?= htmlspecialchars($client['username']) ?>
                                </td>

                                <td>
                                    <div class="client-rating">
                                        ★ <?= number_format((float)$client['rating'], 1) ?>/5
                                        <small>
                                            (<?= (int)$client['pesanan'] ?> pesanan)
                                        </small>
                                    </div>
                                </td>

                                <td>
                                    <?= htmlspecialchars($client['posisi'] ?? '--') ?>
                                </td>

                                <td>
                                    <form action="../proses/accept-client.php" method="POST">
                                        <input
                                            type="hidden"
                                            name="id_client"
                                            value="<?= (int)$client['id_client'] ?>"
                                        >

                                        <button type="submit" class="btn-terima">
                                            Terima
                                        </button>
                                    </form>
                                </td>
                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="4" class="empty">
                                Belum ada permintaan service.
                            </td>
                        </tr>

                    <?php endif; ?>


                </tbody>
            </table>
        </div>

    </section>

</main>

<footer>
    &copy; 2026 Serlok Parani. All Rights Reserved.
</footer>

</body>
</html>
