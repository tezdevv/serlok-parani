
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

$id_client = (int) $_SESSION["id_client"];
$id_rating = (int) ($_GET["id_rating"] ?? 0);

$stmt = $conn->prepare(
    "SELECT sr.id_rating, o.nama_bengkel, o.nama_pemilik
     FROM service_rating sr
     JOIN owner o ON sr.id_owner = o.id_owner
     WHERE sr.id_rating = ?
       AND sr.id_client = ?
       AND sr.rating_client IS NULL
     LIMIT 1"
);

$stmt->bind_param("ii", $id_rating, $id_client);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$data) {
    die("Transaksi rating tidak ditemukan atau sudah dinilai.");
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rating Bengkel - Serlok Parani</title>
    <link rel="stylesheet" href="../rating.css">
</head>
<body>

<div class="navbar">
    Serlok <span>Parani.</span>
</div>

<div class="rating-container">
    <div class="rating-card">

        <h2>Bagaimana pelayanan kami?</h2>
        <p>Berikan penilaian terhadap pelayanan bengkel yang kamu gunakan.</p>

        <div class="rating-name">
            <?= htmlspecialchars($data["nama_bengkel"]) ?>
        </div>

        <form action="../proses/save-rating-client.php" method="POST">

            <input type="hidden" name="id_rating"
                   value="<?= $id_rating ?>">

            <div class="stars">
                <?php for ($i = 5; $i >= 1; $i--): ?>
                    <input type="radio" id="star<?= $i ?>"
                           name="rating" value="<?= $i ?>"
                           required>
                    <label for="star<?= $i ?>">★</label>
                <?php endfor; ?>
            </div>

            <p>Pilih 1 sampai 5 bintang</p>

            <button type="submit" class="rating-button">
                Kirim Rating
            </button>

        </form>
    </div>
</div>

</body>
</html>
