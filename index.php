<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil input
    $a = isset($_POST['angka1']) ? (int)$_POST['angka1'] : 0;
    $b = isset($_POST['angka2']) ? (int)$_POST['angka2'] : 0;

    // Algoritma Euclidean
    function hitungFPB($x, $y) {
        $x = abs($x);
        $y = abs($y);
        while ($y != 0) {
            $temp = $y;
            $y = $x % $y;
            $x = $temp;
        }
        return $x;
    }

    $fpb = hitungFPB($a, $b);
    $keterangan = ($fpb == 1) 
        ? "Kedua angka RELATIF PRIMA" 
        : "TIDAK RELATIF PRIMA";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator FPB Euclidean</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Segoe+UI:wght@400;500;600&display=swap');
        
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #f0f0f0;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            max-width: 520px;
            width: 100%;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .header {
            background: #f8f9fa;
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }
        h1 {
            margin: 0;
            font-size: 24px;
            color: #333;
            font-weight: 600;
        }
        .form-container {
            padding: 30px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #444;
            font-size: 15px;
        }
        input[type="number"] {
            width: 100%;
            padding: 12px 15px;
            font-size: 18px;
            border: 2px solid #ddd;
            border-radius: 6px;
            margin-bottom: 20px;
            box-sizing: border-box;
            transition: border 0.3s;
        }
        input[type="number"]:focus {
            border-color: #007bff;
            outline: none;
        }
        input[type="submit"] {
            width: 100%;
            padding: 14px;
            background: #007bff;
            color: white;
            font-size: 18px;
            font-weight: 600;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.3s;
        }
        input[type="submit"]:hover {
            background: #0056b3;
        }
        .result-container {
            padding: 30px;
            background: #f8f9fa;
            border-top: 1px solid #eee;
        }
        .result-box {
            border-left: 6px solid #007bff;
            padding: 20px;
            background: white;
            border-radius: 6px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }
        .result-box strong {
            font-size: 18px;
            display: block;
            margin-bottom: 12px;
        }
        .keterangan {
            font-size: 17px;
            font-weight: 600;
            color: #28a745;
        }
        .kembali-btn {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 30px;
            background: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            transition: background 0.3s;
        }
        .kembali-btn:hover {
            background: #218838;
        }
        .footer {
            text-align: center;
            padding: 15px;
            font-size: 13px;
            color: #888;
            background: #f8f9fa;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Kalkulator FPB Euclidean</h1>
        </div>

        <div class="result-container">
            <div class="result-box">
                <strong>FPB dari <?= htmlspecialchars($a) ?> dan <?= htmlspecialchars($b) ?> adalah: <?= $fpb ?></strong>
                <div class="keterangan">
                    Keterangan: <?= $keterangan ?>
                </div>
            </div>
            
            <center>
                <a href="index.php" class="kembali-btn">← Hitung Lagi</a>
            </center>
        </div>

        <div class="footer">
            Dibuat untuk tugas Algoritma Euclidean PHP + HTML
        </div>
    </div>
</body>
</html>

<?php
} else {
    // Tampilkan FORM (halaman awal)
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator FPB Euclidean</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Segoe+UI:wght@400;500;600&display=swap');
        
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #f0f0f0;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            max-width: 520px;
            width: 100%;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .header {
            background: #f8f9fa;
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }
        h1 {
            margin: 0;
            font-size: 24px;
            color: #333;
            font-weight: 600;
        }
        .form-container {
            padding: 30px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #444;
            font-size: 15px;
        }
        input[type="number"] {
            width: 100%;
            padding: 12px 15px;
            font-size: 18px;
            border: 2px solid #ddd;
            border-radius: 6px;
            margin-bottom: 20px;
            box-sizing: border-box;
            transition: border 0.3s;
        }
        input[type="number"]:focus {
            border-color: #007bff;
            outline: none;
        }
        input[type="submit"] {
            width: 100%;
            padding: 14px;
            background: #007bff;
            color: white;
            font-size: 18px;
            font-weight: 600;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.3s;
        }
        input[type="submit"]:hover {
            background: #0056b3;
        }
        .footer {
            text-align: center;
            padding: 15px;
            font-size: 13px;
            color: #888;
            background: #f8f9fa;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Kalkulator FPB Euclidean</h1>
        </div>

        <div class="form-container">
            <form action="" method="post">
                <label>Angka 1 (Nilai A):</label>
                <input type="number" name="angka1" value="80" required min="1">
                
                <label>Angka 2 (Nilai B):</label>
                <input type="number" name="angka2" value="20" required min="1">
                
                <input type="submit" value="Hitung FPB">
            </form>
        </div>

        <div class="footer">
            Masukkan dua angka • Tekan tombol untuk menghitung
        </div>
    </div>
</body>
</html>
<?php
}
?>