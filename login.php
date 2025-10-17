<?php
session_start();
date_default_timezone_set("Asia/Jakarta");
echo $_POST['username'];
echo $_POST['password'];

$username_valid = "unnes";
$password_valid = "hayyuk";

// cek apakah input kosong
if (!isset($_POST['username']) || !isset($_POST['password'])) {
    echo "<br>Username atau Password belum diisi";
    exit;
}

if ($_POST['username'] == $username_valid && $_POST['password'] == $password_valid) {

    // simpan data login ke sesi
    $_SESSION["Login"][] = [
        "username" => $_POST['username'],
        "password" => $_POST['password'], // masih tersimpan mentah
        "login_at" => date("Y-m-d H:i:s")
    ];

    echo "<br>Login Berhasil<br>";

    // tampilkan semua riwayat login
    echo "Riwayat Login:<br>";
    foreach ($_SESSION["Login"] as $index => $login) {
        echo ($index + 1) . ". " . $login["username"] . " - " . $login["login_at"] . "<br>";
    }

    echo "<br><a href='logout.php'>Logout</a>";

} else {
    echo "<br>Login Gagal";
    echo "<br><a href='index.html'>Coba Lagi</a>";
}
?>