<?php
session_start();

if (
    !isset($_SESSION["id_client"]) ||
    ($_SESSION["client_login"] ?? false) !== true
) {
    header("Location: login-page-client.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Serlok Parani</title>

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
            background-color: #000000;
            color: white;
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logout-btn {
    background-color: #000000;
    color: white;
    border: none;
    padding: 10px 22px;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s;
}

.logout-btn:hover {
    color: #c0392b;
}

        nav h2 {
            font-size: 24px;
            font-weight: bold;
        }

        nav span {
            color: #ff0000;
        }

        nav p {
            font-size: 13px;
            color: #dbeafe;
        }

        /* CONTENT */
        content {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 40px 20px;
        }

        .welcome {
            margin-bottom: 40px;
        }

        .welcome h1 {
            font-size: 36px;
            margin-bottom: 15px;
        }

        .welcome h1 span {
            color: #d81d1d;
        }

        .welcome p {
            font-size: 16px;
            color: #64748b;
            line-height: 1.6;
        }

        /* BUTTON */
        .menu {
            display: flex;
            gap: 25px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .menu button {
            width: 200px;
            height: 150px;
            border: none;
            border-radius: 15px;
            font-size: 22px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .service {
            background-color: #d81d1d;
            color: white;
        }

        .shop {
            background-color: white;
            color: #d81d1d;
            border: 2px solid #d81d1d !important;
        }

        .menu button:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.12);
        }

        .menu button p {
            margin-top: 12px;
            font-size: 13px;
            font-weight: normal;
        }

        /* FOOTER */
        footer {
            background-color: #2a0f0f;
            color: #cbd5e1;
            text-align: center;
            padding: 20px;
            font-size: 13px;
        }

        /* RESPONSIVE */
        @media (max-width: 500px) {
            .welcome h1 {
                font-size: 28px;
            }

            .menu {
                width: 100%;
                flex-direction: column;
                align-items: center;
                gap: 15px;
            }

            .menu button {
                width: 100%;
                max-width: 300px;
                height: 120px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav>
        <h2>SERLOK <span>PARAN!</span></h2>
        <p>Teknisi & Komponen Terdekat</p>
            <button class="logout-btn" onclick="logout()">LOGOUT</button>
    </nav>

    <!-- CONTENT -->
    <content>

        <div class="welcome">
            <h1>
                HALLO, <span><?= htmlspecialchars($_SESSION["username"] ?? "Client") ?></span><br>
                SELAMAT DATANG
            </h1>

            <p>
                Butuh teknisi atau komponen?
                <br>
                Temukan solusi kebutuhan teknikmu di sini.
            </p>
        </div>

        <div class="menu">

            <button class="service" onclick="service()">
                SERVICE
                <p>Panggil teknisi ke lokasi</p>
            </button>

            <button class="shop" onclick="shop()">
                SHOP
                <p>Cari komponen terdekat</p>
            </button>

        </div>

    </content>

    <!-- FOOTER -->
    <footer>
        &copy; 2026 Serlok Parani. All Rights Reserved.
    </footer>

    <script>
        function service() {
            window.location.href = "service-client.php"
            // alert("Selamat datang di layanan SERVICE!");
        }

        function shop() {
            alert("Fitur shop akan segera datang!");
        }

        function logout() {
            if (confirm("Apakah kamu yakin ingin logout?")) {
                window.location.href = "../proses/logout-client.php";
            }
        }
    </script>

</body>
</html>