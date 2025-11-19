<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pecahan Uang Rupiah</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>💰 Pecahan Uang Rupiah 💰</h2>
    <form method="POST" action="process.php">
        <input type="number" name="uang" placeholder="Masukkan jumlah uang (Rp)" required><br>
        <button type="submit">Hitung Pecahan</button>
    </form>
    
    <?php
    // Menampilkan hasil jika ada data yang dikirim
    if (isset($_GET['result']) && $_GET['result'] === 'success' && isset($_GET['uang'])) {
        $uang = $_GET['uang'];
        $sisa = $uang;
        $pecahan = [100000, 50000, 20000, 10000, 5000, 2000, 1000, 500, 200, 100];
        
        echo "<table>
                <tr><th>Pecahan</th><th>Jumlah Lembar/Keping</th></tr>";
        
        foreach ($pecahan as $nilai) {
            $jumlah = intdiv($sisa, $nilai);
            echo "<tr><td>Rp " . number_format($nilai, 0, ',', '.') . "</td><td>$jumlah</td></tr>";
            $sisa %= $nilai;
        }
        
        echo "</table>";
        echo "<div class='sisa'>Sisa uang: Rp " . number_format($sisa, 0, ',', '.') . "</div>";
        
    }
    ?>
    <div class="card-wrapper">
        <div class="card">
            <table>
                <tr>
                    <td>Wendi Ilyasa</td>
                    <td> - </td>
                    <td>24110036</td>
                </tr>
                <tr>
                    <td>Najuan Fikri Muzaki</td>
                    <td> - </td>
                    <td>24110008</td>
                </tr>
                <tr>
                    <td>Risman Nurrizki</td>
                    <td> - </td>
                    <td>24110034</td>
                </tr>
            </table>
        </div>
    </div>
</div>
</body>
</html>