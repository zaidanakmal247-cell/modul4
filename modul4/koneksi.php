<?php
// Konfigurasi database
$host = "localhost";      // server lokal
$username = "root";       // username default XAMPP
$password = "";           // password default XAMPP = kosong
$database = "modul_webpro"; // nama database yang tadi dibuat

// Membuat koneksi
$conn = new mysqli(
    hostname: $host,
    username: $username,
    password: $password,
    database: $database
);

// Cek apakah koneksi berhasil
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
} else {
    echo "Koneksi ke database berhasil!";
}

// Tutup koneksi
$conn->close();
?>
```

