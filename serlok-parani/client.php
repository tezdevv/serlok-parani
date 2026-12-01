
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pengguna</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">
        <div class="login-box">
            <h1>Verify Akun</h1>
    
            <form action="verify.php" method="POST">
                <label>Username</label>
                <input
                    type="text"
                    name="username"
                    placeholder="Masukkan username"
                    required
                >
    
                <label>Password</label>
                <input
                    type="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                >
    
                <button type="submit">Verify</button>
            </form>
        </div>
    
        <?php
        include "connect.php";
    
        $query = "SELECT id, username, password FROM users";
        $result = mysqli_query($conn, $query);
    
        if (!$result) {
            die("Query gagal: " . mysqli_error($conn));
        }
        ?>
    
        <div class="table-box">
            <h2>Tabel Akun</h2>
    
            <table border="1" cellpadding="8" cellspacing="0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Password</th>
                    </tr>
                </thead>
    
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td><?= htmlspecialchars((string)$row['id']) ?></td>
                            <td><?= htmlspecialchars($row['username']) ?></td>
                            <td><?= htmlspecialchars($row['password']) ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    
        <?php mysqli_free_result($result); ?>
    </div>

</body>
</html>
