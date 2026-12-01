
<?php
require_once "../config/connect.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../common/sign-all.html");
    exit;
}

// Mengambil data dari form
$nama_bengkel = trim($_POST["nama_bengkel"] ?? "");
$nama_pemilik = trim($_POST["nama_pemilik"] ?? "");
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";

// Validasi input
if (
    $nama_bengkel === "" ||
    $nama_pemilik === "" ||
    $email === "" ||
    $password === ""
) {
    die("Semua field wajib diisi!");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Format email tidak valid!");
}

if (strlen($password) < 8) {
    die("Password minimal 8 karakter!");
}

// Periksa email pada tabel owner
$stmt = $conn->prepare(
    "SELECT id_owner FROM owner WHERE email = ?"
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

// Simpan data owner
$stmt = $conn->prepare(
    "INSERT INTO owner
     (nama_bengkel, nama_pemilik, email, password, status)
     VALUES (?, ?, ?, ?, 'netral')"
);

$stmt->bind_param(
    "ssss",
    $nama_bengkel,
    $nama_pemilik,
    $email,
    $hashed_password
);

if ($stmt->execute()) {
    $stmt->close();

    echo "<script>
        alert('Registrasi owner berhasil!');
        window.location.href = '../owner/login-page-owner.html';
    </script>";
    exit;

} else {
    echo "Registrasi owner gagal: " . $conn->error;
}

$stmt->close();
?>
