<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id  = $_SESSION['user_id'];
    $kategori = $_POST['kategori'];
    $sekolah  = $_POST['sekolah'];
    $deskripsi = $_POST['deskripsi'];
    $kode     = 'SIM' . strtoupper(substr(uniqid(), -5));
    $status   = 'Menunggu';

    $sql  = "INSERT INTO laporan (user_id, kode, kategori, sekolah, deskripsi, status) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isssss", $user_id, $kode, $kategori, $sekolah, $deskripsi, $status);

    if ($stmt->execute()) {
        header("Location: dashboard.php");
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}
$conn->close();
?>