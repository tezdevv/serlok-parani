
<?php
require_once "../config/connect.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../common/sign-all.html");
    exit;
}

// Mengambil data dari form
$nama = trim($_POST["nama"] ?? "");
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";

// Validasi input
if ($nama === "" || $email === "" || $password === "") {
    die("Semua field wajib diisi!");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Format email tidak valid!");
}

if (strlen($password) < 8) {
    die("Password minimal 8 karakter!");
}

// Cek email pada tabel client
$stmt = $conn->prepare(
    "SELECT id_client FROM client WHERE email = ?"
);

$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $stmt->close();
    die("Email sudah terdaftar!");
}

$stmt->close();

// Hash password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Simpan client
$stmt = $conn->prepare(
    "INSERT INTO client (username, email, password, status, posisi)
     VALUES (?, ?, ?, 'complete', '')"
);

$stmt->bind_param(
    "sss",
    $nama,
    $email,
    $hashed_password
);

if ($stmt->execute()) {
    $stmt->close();

    echo "<script>
        alert('Sign-in berhasil!');
        window.location.href = '../client/login-page-client.php';
    </script>";
    exit;

} else {
    echo "Registrasi client gagal: " . $conn->error;
}

$stmt->close();
?>
