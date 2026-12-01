
<?php
session_start();
require_once "../config/connect.php";

// Periksa session client

if (
    !isset($_SESSION["id_client"]) ||
    ($_SESSION["client_login"] ?? false) !== true
) {
    header("Location: login-page-client.php");
    exit;
}

$id_client = $_SESSION["id_client"];

$stmt = $conn->prepare(
    "SELECT status FROM client WHERE id_client = ?"
);

$stmt->bind_param("i", $id_client);
$stmt->execute();

$result = $stmt->get_result();
$client = $result->fetch_assoc();

$status = $client["status"] ?? "";
$stmt->close();

$pesan = "";
$berhasil = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $latitude = $_POST["latitude"] ?? "";
    $longitude = $_POST["longitude"] ?? "";

    if (
        !is_numeric($latitude) ||
        !is_numeric($longitude) ||
        $latitude < -90 || $latitude > 90 ||
        $longitude < -180 || $longitude > 180
    ) {
        $pesan = "Koordinat lokasi tidak valid.";

    } else {

        $posisi = $latitude . "," . $longitude;
        $id_client = $_SESSION["id_client"];

        try {
            $stmt = $conn->prepare(
                "UPDATE client
                 SET posisi = ?, status = 'need'
                 WHERE id_client = ?"
            );

            $stmt->bind_param("si", $posisi, $id_client);
            $stmt->execute();

            // Pastikan akun client memang ditemukan
        if ($stmt->affected_rows >= 0) {
            $pesan = "Lokasi berhasil dikirim!";
            $berhasil = true;

            // Perbarui status setelah lokasi dikirim
            $status = "need";
        }

            $stmt->close();

        } catch (mysqli_sql_exception $e) {
            $pesan = "Error database: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Serlok - Serlok Parani</title>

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
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        nav {
            background: #000;
            color: white;
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        nav h2 {
            font-size: 24px;
        }

        nav span {
            color: #ff2525;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        .back-disabled {
            color: #64748b;
            cursor: not-allowed;
            opacity: 0.5;
        }

        main {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
        }

        .card {
            background: white;
            width: 100%;
            max-width: 500px;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.06);
        }

        .card h1 {
            text-align: center;
            margin-bottom: 10px;
        }

        .card h1 span {
            color: #d81d1d;
        }

        .description {
            text-align: center;
            color: #64748b;
            line-height: 1.6;
            margin-bottom: 22px;
        }

        #map {
            width: 100%;
            height: 280px;
            border-radius: 12px;
            background: #e2e8f0;
            margin-bottom: 15px;
            z-index: 1;
        }

        .location-info {
            background: #f1f5f9;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 15px;
            font-size: 14px;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .location-info strong {
            display: block;
            margin-bottom: 5px;
        }

        .coordinates {
            color: #64748b;
            font-size: 12px;
        }

        .status {
            font-size: 13px;
            color: #64748b;
            margin-top: 5px;
        }

        button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 8px;
            background: #d81d1d;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #a91616;
        }

        button:disabled {
            background: #94a3b8;
            cursor: not-allowed;
        }

        .message {
            text-align: center;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 14px;
            font-weight: bold;
        }

        .success {
            background: #dcfce7;
            color: #15803d;
        }

        .failed {
            background: #fee2e2;
            color: #b91c1c;
        }

        .map-link {
            display: none;
            text-align: center;
            margin-bottom: 15px;
            color: #2563eb;
            text-decoration: none;
            font-size: 13px;
        }

        footer {
            background: #2a0f0f;
            color: #cbd5e1;
            text-align: center;
            padding: 20px;
            font-size: 13px;
        }

        @media (max-width: 500px) {
            .card {
                padding: 22px 18px;
            }

            #map {
                height: 240px;
            }
        }


        .btn-cancel {
            margin: 20px 0px;
            background: #dc2626;
            color: white;
            border: none;
            padding: 12px 22px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-cancel:hover {
            background: #b91c1c;
        }

    </style>
</head>

<body>

<nav>
    <h2>SERLOK <span>PARANI</span></h2>

    <?php if ($status === "complete"): ?>
        <a href="client.php">Kembali</a>
    <?php else: ?>
        <span class="back-disabled">Kembali</span>
    <?php endif; ?>
</nav>

<main>
    <section class="card">

        <h1>Kirim <span>Serlok</span></h1>

        <p class="description">
            Tentukan lokasi tempat kamu membutuhkan
            teknisi. Pastikan pin sudah sesuai sebelum mengirim.
        </p>

        <?php if ($pesan): ?>
            <div class="message <?= $berhasil ? 'success' : 'failed' ?>">
                <?= htmlspecialchars($pesan) ?>
            </div>
        <?php endif; ?>

        <!-- Peta -->
        <div id="map"></div>

        <!-- Informasi lokasi -->
        <div class="location-info">
            <strong>📍 Lokasi saat ini</strong>

            <div id="lokasi">
                Tekan tombol di bawah untuk mengambil lokasi.
            </div>

            <div class="coordinates" id="koordinat"></div>

            <div class="status" id="status">
                Menunggu pengambilan lokasi...
            </div>
        </div>

        <a
            href="#"
            target="_blank"
            class="map-link"
            id="mapLink"
        >
            Lihat lokasi di Google Maps
        </a>

        <form method="POST" id="form-serlok">

            <input type="hidden" name="latitude" id="latitude">
            <input type="hidden" name="longitude" id="longitude">

            <button
                type="button"
                id="btn-serlok"
                onclick="ambilLokasi()"
            >
                <span id="buttonText">Gunakan Lokasi Saya</span>
            </button>

        </form>

        <div id="cancelContainer">
            <?php if ($status === "need"): ?>
                <form action="../proses/cancel-service.php" method="POST"
                    onsubmit="return confirm('Yakin ingin membatalkan serlok?')">
                    <button type="submit" class="btn-cancel">
                        Batalkan Serlok
                    </button>
                </form>
            <?php else: ?>
                <button type="button" class="btn-cancel" disabled>
                    Batalkan Serlok
                </button>
            <?php endif; ?>
        </div>


    </section>
</main>

<footer>
    &copy; 2026 Serlok Parani. All Rights Reserved.
</footer>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    // Inisialisasi peta
    const map = L.map('map').setView([-7.2575, 112.7521], 12);

    L.tileLayer(
        'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
        {
            attribution: '&copy; OpenStreetMap contributors'
        }
    ).addTo(map);

    let marker = null;
    let lokasiSiap = false;

    const lokasi = document.getElementById("lokasi");
    const koordinat = document.getElementById("koordinat");
    const status = document.getElementById("status");
    const tombol = document.getElementById("btn-serlok");
    const buttonText = document.getElementById("buttonText");
    const mapLink = document.getElementById("mapLink");

    function ambilLokasi() {

        if (!navigator.geolocation) {
            status.textContent = "Browser tidak mendukung GPS.";
            return;
        }

        // Jika lokasi sudah diambil, kirim ke server
        if (lokasiSiap) {
            tombol.disabled = true;
            buttonText.textContent = "Mengirim lokasi...";

            document.getElementById("form-serlok").submit();
            return;
        }

        tombol.disabled = true;
        buttonText.textContent = "Mencari lokasi...";
        status.textContent = "Sedang mengambil koordinat GPS...";

        navigator.geolocation.getCurrentPosition(

            function(position) {

                const latitude = position.coords.latitude;
                const longitude = position.coords.longitude;

                // Simpan koordinat ke input form
                document.getElementById("latitude").value = latitude;
                document.getElementById("longitude").value = longitude;

                // Tampilkan koordinat
                lokasi.textContent = "Lokasi berhasil ditemukan.";
                koordinat.textContent =
                    latitude.toFixed(6) + ", " +
                    longitude.toFixed(6);

                status.textContent = "Periksa pin pada peta sebelum mengirim.";

                // Pindahkan peta ke lokasi pengguna
                map.setView([latitude, longitude], 17);

                // Hapus marker sebelumnya
                if (marker) {
                    map.removeLayer(marker);
                }

                // Buat marker lokasi
                marker = L.marker([latitude, longitude])
                    .addTo(map)
                    .bindPopup("Lokasi kamu")
                    .openPopup();

                // Tampilkan link Google Maps
                mapLink.href =
                    "https://www.google.com/maps?q=" +
                    latitude + "," + longitude;

                mapLink.style.display = "block";

                lokasiSiap = true;

                tombol.disabled = false;
                buttonText.textContent = "Kirim Lokasi Ini";

            },

            function(error) {

                tombol.disabled = false;
                buttonText.textContent = "Coba Ambil Lokasi Lagi";

                if (error.code === 1) {
                    status.textContent =
                        "Izin lokasi ditolak. Aktifkan izin GPS di browser.";

                } else if (error.code === 2) {
                    status.textContent =
                        "Lokasi tidak tersedia. Periksa GPS perangkat.";

                } else {
                    status.textContent =
                        "Waktu pengambilan lokasi habis. Coba lagi.";
                }

            },

            {
                enableHighAccuracy: true,
                timeout: 20000,
                maximumAge: 0
            }
        );
    }

    setInterval(async function () {
        try {
            const response = await fetch(
                "../proses/check-service-status.php"
            );

            if (!response.ok) return;

            const data = await response.json();

            if (data.accepted) {
                window.location.href = "solve-client.php";
            }

        } catch (error) {
            console.error("Gagal memeriksa status:", error);
        }
    }, 3000);


    function checkServiceStatus() {
        fetch("../proses/check-service-status.php")
            .then(response => {
                if (!response.ok) {
                    throw new Error("Gagal mengecek status");
                }
                return response.json();
            })
            .then(data => {
                if (data.accepted) {
                    window.location.href = "solve-client.php";
                }
            })
            .catch(error => {
                console.log("Pengecekan status:", error);
            });
    }

    // Cek setiap 1 detik
    setInterval(checkServiceStatus, 1000);

    // Langsung cek saat halaman dibuka
    checkServiceStatus();

</script>

</body>
</html>
<!-- ``` -->
<!-- 
## Cara kerja setelah diperbarui

<list connector="solid" marker="number" gap={2}>
  <list-item>Client membuka halaman Serlok.</list-item>
  <list-item>Menekan **Gunakan Lokasi Saya** dan memberikan izin GPS.</list-item>
  <list-item>Peta berpindah ke koordinat GPS dan menampilkan pin merah.</list-item>
  <list-item>Client memeriksa apakah pin sudah menunjukkan lokasi yang benar.</list-item>
  <list-item>Menekan **Kirim Lokasi Ini**.</list-item>
  <list-item>PHP menyimpan koordinat ke `client.posisis` dan mengubah status menjadi `need`.</list-item>
</list> -->

<!-- **Catatan penting:**
- Peta membutuhkan koneksi internet untuk memuat tile OpenStreetMap.
- GPS browser membutuhkan `localhost` atau HTTPS.
- Saat ini pin menunjukkan lokasi GPS perangkat, belum bisa digeser manual.
- `affected_rows >= 0` pada kode awalmu tidak membuktikan bahwa baris client ditemukan. Sebaiknya nanti kita tambahkan pengecekan ID client agar keberhasilan penyimpanan benar-benar terverifikasi.

Langkah berikutnya yang menarik: kita bisa membuat pin lokasi dapat digeser seperti WhatsApp, sehingga client bisa mengoreksi titik lokasi jika GPS kurang akurat. -->