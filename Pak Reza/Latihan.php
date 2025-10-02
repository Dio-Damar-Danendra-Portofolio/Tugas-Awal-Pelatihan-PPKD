<!DOCTYPE html>
<html lang="id-ID">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasus Simulasi Permohonan</title>
    <style>
        button{
            cursor: pointer;
        }
    </style>
</head>
<body bgcolor="yellow" style="text-align: center; justify-content: center; align-items: center;">
<h1>Perhitungan Angsuran Permohonan</h1>
    <form action="" method="post">
    <label for="jumlah_permohonan">Jumlah Permohonan: </label>
    <input type="number" name="jumlah_permohonan" id="jumlah_permohonan" required>
    <br><br>
    <label for="jangka_waktu">Jangka Waktu: </label>
    <select name="jangka_waktu" id="jangka_waktu">
        <option value="6">6 Bulan</option>
        <option value="12">12 Bulan</option>
        <option value="18">18 Bulan</option>
        <option value="24">24 Bulan</option>
        <option value="30">30 Bulan</option>
        <option value="36">36 Bulan</option>
        <option value="42">42 Bulan</option>
        <option value="48">48 Bulan</option>
        <option value="54">54 Bulan</option>
        <option value="60">60 Bulan</option>
    </select>
    <br><br>
    <button type="submit" name="proses">Proses</button>
    </form>
    <?php
        $hasil = 0;
        $hasil_per_bulan = 0;
        if (isset($_POST['proses'])) {
        $jumlah_permohonan = $_POST['jumlah_permohonan'];
        $jangka_waktu = $_POST['jangka_waktu'];
        $rate = 18/100;

        // ($nominal * $rate) / 12 * $jangka_waktu
        $hasil = ($jumlah_permohonan * $rate / $jangka_waktu) + ($jumlah_permohonan / $jangka_waktu);
        }

    ?>
    <p><strong>Estimasi Angsuran per Bulan: <?php echo "Rp. " . number_format($hasil) ?></strong></p>
</body>
</html>