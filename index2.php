<?php
session_start();

// Membuat array session untuk menyimpan catatan
if (!isset($_SESSION['catatan'])) {
    $_SESSION['catatan'] = [];
}

// Menambah catatan baru
if (isset($_POST['catatan']) && $_POST['catatan'] != "") {

    $catatanBaru = htmlspecialchars($_POST['catatan']);

    $_SESSION['catatan'][] = $catatanBaru;

    // Redirect agar data GET hilang dari URL
    header("Location: index.php");
    exit();
}
?>
<!-- no 1-20 Sri Muji Rahayu 30 -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Aplikasi Catatan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 80%;
            max-width: 700px;
            margin: 40px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #333;
        }

        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            resize: none;
            font-size: 15px;
        }

        .btn {
            margin-top: 10px;
            background: #ee94ee;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
        }

        .btn:hover {
            background: #ee94ee;
        }

        .catatan-list {
            margin-top: 30px;
        }

        .catatan-item {
            background: #dbd3db;
            padding: 15px;
            border-left: 5px solid #ee94ee;
            margin-bottom: 15px;
            border-radius: 5px;
        }

        .nomor {
            font-weight: bold;
            color: #ee94ee;
        }
    </style>
</head>
<!-- no 22-94 Puja Sonia Wati 15,Ringgit Berlyan Juna 24 -->
<body>

<div class="container">

    <h2>📝 Aplikasi Catatan Sederhana</h2>

    <form method="post" action="">
        <label>Masukkan Catatan:</label><br><br>

        <textarea name="catatan" rows="4" placeholder="Tulis catatan di sini..."></textarea>

        <br>

        <input type="submit" value="Simpan Catatan" class="btn">
    </form>

    <div class="catatan-list">

        <h3>Daftar Catatan:</h3>

        <?php
        if (count($_SESSION['catatan']) > 0) {

            foreach ($_SESSION['catatan'] as $index => $isi) {
                echo "
                <div class='catatan-item'>
                    <span class='nomor'>Catatan " . ($index + 1) . "</span>
                    <p>$isi</p>
                </div>
                ";
            }

        } else {
            echo "<p>Belum ada catatan.</p>";
        }
        ?>

    </div>

</div>

</body>
</html>
<!-- no 96-138 Shinta Ayu Nur Salma 29 -->