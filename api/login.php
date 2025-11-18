<?php
session_start();
include __DIR__ . "/../connection.php";

// Proses login
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$username' AND password='$password'");
    $cek = mysqli_fetch_assoc($query);

    if ($cek) {
        $_SESSION['admin'] = $cek['username'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username atau password salah";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta charset="UTF-8">
    <link rel="shortcut icon" href="assets/logo(1).png" type="image/x-icon">
    <link rel="stylesheet" href="style/main.css">
    <link rel="stylesheet" href="style/login.css">
    <title>#AyoKeTAPUT - Admin</title>
</head>

<body>

    <div id="preloader">
        <div class="preloader-img">
            <img src="assets/logo(1).png" alt="">
        </div>
        <div class="spinner"></div>
    </div>

    <div class="login-box">
        <div class="login-image">
            <img src="assets/logo(1).png" alt="" class="pemkab-logo">
        </div>
        <h2>LOGIN ADMIN</h2>
        <?php if (isset($error))
            echo "<p class='error'>$error</p>"; ?>
        <form method="post">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Login</button>
        </form>
    </div>

    <script src="script/main.js"></script>
</body>

</html>