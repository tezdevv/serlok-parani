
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

// Ambil data client yang sedang ditangani owner
$stmt = $conn->prepare(
    "SELECT
        c.id_client,
        c.username,
        c.posisi,
        c.status,
        c.konfirmasi_kedatangan,
        o.nama_bengkel,
        o.nama_pemilik
     FROM owner o
     JOIN client c
        ON c.id_owner_aktif = o.id_owner
     WHERE o.id_owner = ?
       AND o.status = 'working'
       AND c.status = 'solve'
     LIMIT 1"
);

$stmt->bind_param("i", $id_owner);
$stmt->execute();

$result = $stmt->get_result();
$client = $result->fetch_assoc();

$stmt->close();

// Jika tidak ada client yang sedang ditangani
if (!$client) {
    header("Location: owner.php");
    exit;
}

// Pisahkan koordinat latitude dan longitude
$koordinat = explode(",", $client["posisi"] ?? "");

if (
    count($koordinat) !== 2 ||
    !is_numeric(trim($koordinat[0])) ||
    !is_numeric(trim($koordinat[1]))
) {
    exit("Koordinat client tidak valid.");
}

$latitude = (float) trim($koordinat[0]);
$longitude = (float) trim($koordinat[1]);

// Validasi rentang koordinat
if (
    $latitude < -90 || $latitude > 90 ||
    $longitude < -180 || $longitude > 180
) {
    exit("Nilai koordinat berada di luar jangkauan.");
}

$sudahTiba = (int)$client["konfirmasi_kedatangan"] === 1;
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Working Owner - Serlok Parani</title>

    <!-- Leaflet CSS -->
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    >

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

        /* NAVBAR */

        nav {
            background: #000;
            color: white;
            padding: 20px 8%;
        }

        nav h2 {
            font-size: 24px;
        }

        nav span {
            color: #ff2525;
        }

        /* CONTENT */

        main {
            padding: 35px 8%;
        }

        /* CARD */

        .info-card,
        .map-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .info-card h2,
        .map-card h2 {
            margin-bottom: 15px;
        }

        .info-card p {
            margin: 9px 0;
            color: #64748b;
            line-height: 1.5;
        }

        /* MAP */

        #map {
            width: 100%;
            height: 450px;
            border-radius: 10px;
            z-index: 1;
        }

        /* GOOGLE MAPS BUTTON */

        .btn-navigasi {
            display: inline-block;
            margin-top: 15px;
            padding: 12px 20px;
            background: #d81d1d;
            color: white;
            text-decoration: none;
            border-radius: 7px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-navigasi:hover {
            background: #a91616;
        }

        /* FINISH BUTTON */

        .btn-selesai {
            background: #16a34a;
            color: white;
            border: none;
            padding: 13px 22px;
            border-radius: 7px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 20px;
            transition: 0.3s;
        }

        .btn-selesai:hover {
            background: #15803d;
        }

        /* WAITING MESSAGE */

        .waiting {
            background: #fff7ed;
            color: #c2410c !important;
            padding: 13px;
            border-radius: 7px;
            margin-top: 20px !important;
            font-weight: bold;
        }

        /* SUCCESS MESSAGE */

        .arrival {
            background: #f0fdf4;
            color: #15803d !important;
            padding: 13px;
            border-radius: 7px;
            margin-top: 20px !important;
            font-weight: bold;
        }

        /* RESPONSIVE */

        @media(max-width: 600px) {

            nav {
                padding: 18px 5%;
            }

            nav h2 {
                font-size: 20px;
            }

            main {
                padding: 25px 5%;
            }

            .info-card,
            .map-card {
                padding: 20px;
            }

            #map {
                height: 350px;
            }

        }

    </style>

</head>

<body>

    <!-- NAVBAR -->

    <nav>
        <h2>SERLOK <span>PARANI</span></h2>
    </nav>


    <main>

        <!-- INFORMASI CLIENT -->

        <section class="info-card">

            <h2>Detail Permintaan Service</h2>

            <p>
                Nama Client:
                <strong>
                    <?= htmlspecialchars($client["username"]) ?>
                </strong>
            </p>

            <p>
                Nama Bengkel:
                <strong>
                    <?= htmlspecialchars($client["nama_bengkel"]) ?>
                </strong>
            </p>

            <p>
                Pemilik Bengkel:
                <strong>
                    <?= htmlspecialchars($client["nama_pemilik"]) ?>
                </strong>
            </p>

            <p>
                ID Client:
                <?= (int)$client["id_client"] ?>
            </p>

            <p>
                Latitude:
                <?= htmlspecialchars((string)$latitude) ?>
            </p>

            <p>
                Longitude:
                <?= htmlspecialchars((string)$longitude) ?>
            </p>


            <!-- NAVIGASI GOOGLE MAPS -->

            <a
                class="btn-navigasi"
                href="https://www.google.com/maps/dir/?api=1&destination=<?= urlencode($latitude . ',' . $longitude) ?>"
                target="_blank"
                rel="noopener noreferrer"
            >
                Buka Navigasi Google Maps
            </a>


            <!-- STATUS KEDATANGAN CLIENT -->

            <?php if ($sudahTiba): ?>

                <p class="arrival">
                    Client telah mengonfirmasi bahwa bengkel sudah tiba.
                </p>

                <form
                    action="../proses/finish-service.php"
                    method="POST"
                    onsubmit="return confirm('Yakin service sudah selesai dilakukan?')"
                >

                    <button
                        type="submit"
                        class="btn-selesai"
                    >
                        Service Sudah Dilakukan
                    </button>

                </form>

            <?php else: ?>

                <p class="waiting">
                    Menunggu client mengonfirmasi kedatangan bengkel.
                </p>

            <?php endif; ?>

        </section>


        <!-- PETA CLIENT -->

        <section class="map-card">

            <h2>Lokasi Client</h2>

            <div id="map"></div>

        </section>

    </main>


    <!-- LEAFLET JAVASCRIPT -->

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>

        // Koordinat client dari database PHP
        const clientLat = <?= json_encode($latitude) ?>;
        const clientLng = <?= json_encode($longitude) ?>;


        // Inisialisasi peta
        const map = L.map('map').setView(
            [clientLat, clientLng],
            16
        );


        // OpenStreetMap
        L.tileLayer(
            'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
            {
                attribution: '&copy; OpenStreetMap contributors'
            }
        ).addTo(map);


        // Marker lokasi client
        const clientMarker = L.marker([
            clientLat,
            clientLng
        ]).addTo(map);


        // Popup marker
        clientMarker.bindPopup(
            "<b>Lokasi Client</b><br>Tujuan service"
        ).openPopup();

    </script>

</body>
</html>
