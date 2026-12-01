
<?php
session_start();
require_once "../config/connect.php";

if (
    !isset($_SESSION["id_client"]) ||
    ($_SESSION["client_login"] ?? false) !== true
) {
    header("Location: login-page-client.php");
    exit;
}

$id_client = $_SESSION["id_client"];

$stmt = $conn->prepare(
    "SELECT
        c.id_client,
        c.status,
        c.konfirmasi_kedatangan,
        o.nama_bengkel,
        o.nama_pemilik,
        o.rating AS rating_owner,
        o.pesanan AS pesanan_owner
     FROM client c
     JOIN owner o
        ON c.id_owner_aktif = o.id_owner
     WHERE c.id_client = ?
       AND c.status = 'solve'
       AND c.id_owner_aktif IS NOT NULL
     LIMIT 1"
);

$stmt->bind_param("i", $id_client);
$stmt->execute();

$client = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$client) {
    header("Location: client.php");
    exit;
}

$sudahTiba = (int)$client["konfirmasi_kedatangan"] === 1;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menunggu Bengkel - Serlok Parani</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7fc;
            color: #1e293b;
        }

        nav {
            background: #000;
            color: white;
            padding: 20px 8%;
        }

        nav span {
            color: #ff2525;
        }

        main {
            max-width: 650px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .owner-rating {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #fff8e6;
            color: #e6a000;
            padding: 8px 13px;
            border-radius: 8px;
            margin-top: 15px;
            font-size: 14px;
            font-weight: bold;
        }

        .owner-rating .star {
            font-size: 17px;
        }

        .owner-rating small {
            color: #777;
            font-size: 11px;
            font-weight: normal;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 14px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,.05);
        }

        .workshop {
            background: #f8fafc;
            padding: 22px;
            border-radius: 10px;
            margin: 25px 0;
        }

        .animation {
            width: 75px;
            height: 75px;
            border: 6px solid #fee2e2;
            border-top-color: #d81d1d;
            border-radius: 50%;
            margin: 25px auto;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .description {
            color: #64748b;
            line-height: 1.6;
            margin-top: 12px;
        }

        .btn-confirm {
            background: #d81d1d;
            color: white;
            border: none;
            padding: 13px 22px;
            border-radius: 7px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 20px;
        }

        .btn-confirm:hover {
            background: #a91616;
        }

        .success {
            color: #15803d;
            font-weight: bold;
            margin-top: 20px;
        }
        
    </style>
</head>

<body>

<nav>
    <h2>SERLOK <span>PARANI</span></h2>
</nav>

<main>
    <section class="card">

        <h2>
            <?= $sudahTiba ? "Bengkel Telah Tiba!" : "Menunggu Kedatangan Bengkel" ?>
        </h2>

        <div class="workshop">
            <h3>
                <?= htmlspecialchars($client["nama_bengkel"]) ?>
            </h3>

            <p style="margin-top: 8px; color: #64748b;">
                Pemilik:
                <?= htmlspecialchars($client["nama_pemilik"]) ?>
            </p>

            <div class="owner-rating">
                <span class="star">★</span>

                <?= number_format((float)$client["rating_owner"], 1) ?>/5

                <small>
                    (<?= (int)$client["pesanan_owner"] ?> penilaian)
                </small>
            </div>
        </div>

        <?php if (!$sudahTiba): ?>

            <div class="animation"></div>

            <p class="description">
                Permintaan service kamu telah diterima.
                Silakan tunggu hingga teknisi dari bengkel
                tiba di lokasi kamu.
            </p>

            <form action="../proses/confirm-arrival.php" method="POST"
                  onsubmit="return confirm('Apakah bengkel benar-benar sudah tiba?')">

                <button type="submit" class="btn-confirm">
                    Bengkel Sudah Tiba
                </button>

            </form>

        <?php else: ?>

            <p class="success">
                Kedatangan bengkel berhasil dikonfirmasi.
            </p>

            <p class="description">
                Silakan lanjutkan proses service bersama teknisi.
            </p>

        <?php endif; ?>

    </section>
</main>

<script>
    async function checkPendingRating() {
        try {
            const response = await fetch(
                "../proses/check-pending-rating.php",
                { cache: "no-store" }
            );
    
            if (!response.ok) return;
    
            const data = await response.json();
    
            if (data.pending) {
                window.location.href =
                    "rating-client.php?id_rating=" + data.id_rating;
            }
    
        } catch (error) {
            console.error("Gagal mengecek rating:", error);
        }
    }
    
    checkPendingRating();
    setInterval(checkPendingRating, 2000);
</script>


</body>
</html>
