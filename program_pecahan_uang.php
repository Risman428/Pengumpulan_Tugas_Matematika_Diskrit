<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pecahan Uang Rupiah</title>
<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background: linear-gradient(135deg, #4facfe, #00f2fe);
        color: #333;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }
    .container {
        background: white;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        width: 360px;
        text-align: center;
    }
    h2 {
        color: #0078ff;
        margin-bottom: 20px;
    }
    input[type="number"] {
        width: 80%;
        padding: 10px;
        border-radius: 8px;
        border: 1px solid #aaa;
        text-align: center;
        font-size: 16px;
    }
    button {
        margin-top: 15px;
        padding: 10px 20px;
        background-color: #0078ff;
        color: white;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: 0.3s;
        font-size: 16px;
    }
    button:hover {
        background-color: #005fcc;
    }
    table {
        margin-top: 20px;
        width: 100%;
        border-collapse: collapse;
    }
    th, td {
        padding: 10px;
        border-bottom: 1px solid #ddd;
    }
    th {
        background-color: #0078ff;
        color: white;
    }
    .sisa {
        margin-top: 10px;
        font-weight: bold;
        color: #ff5500;
    }
</style>
</head>
<body>
<div class="container">
    <h2>💰 Pecahan Uang Rupiah 💰</h2>
    <form method="POST">
        <input type="number" name="uang" placeholder="Masukkan jumlah uang (Rp)" required><br>
        <button type="submit">Hitung Pecahan</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $uang = $_POST["uang"];
        $sisa = $uang; // Simpan untuk menghitung sisa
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
</div>
</body>
</html>