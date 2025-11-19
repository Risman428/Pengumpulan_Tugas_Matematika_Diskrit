<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validasi input
    if (isset($_POST['uang']) && is_numeric($_POST['uang'])) {
        $uang = intval($_POST['uang']);
        
        // Redirect kembali ke index.php dengan data hasil
        header("Location: index.php?result=success&uang=" . $uang);
        exit();
    } else {
        // Jika input tidak valid, redirect dengan pesan error
        header("Location: index.php?result=error");
        exit();
    }
} else {
    // Jika akses langsung, redirect ke halaman utama
    header("Location: index.php");
    exit();
}
?>