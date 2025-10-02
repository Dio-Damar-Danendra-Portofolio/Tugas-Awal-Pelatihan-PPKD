<a href="4.php?deposito">Perhitungan Deposito</a>
<a href="4.php?pembiayaan">Perhitungan Pembiayaan</a>
    <?php if (isset($_GET['pembiayaan'])) : ?>
        <h1>Pembiayaan</h1>
        <?php require_once "Pembiayaan.php"; ?>
    <?php elseif (isset($_GET['deposito'])) :?>
    <h1>Perhitungan Deposito</h1>
    <form action="" method="post">
    <label for="nominal">Nominal Deposito: </label>
    <input type="text" name="nominal" id="nominal" required>
    <?php 
        for ($i=0; $i < 2; $i++) { 
            echo "<br>";
        }
    ?>
    <label for="jangka_waktu">Jangka Waktu: </label>
    <select name="jangka_waktu" id="jangka_waktu">
        <option value="1">1 Bulan</option>
        <option value="3">3 Bulan</option>
        <option value="6">6 Bulan</option>
        <option value="12">12 Bulan</option>
    </select>
    <?php 
    $hasil = 0;
    $hasil_per_bulan = 0;
        for ($i=0; $i < 2; $i++) { 
            echo "<br>";
        }
    ?>
    <button type="submit" name="proses">Proses</button>
    </form>
    <p><strong>Nilai Estimasi Hasil per Tahun: <?php echo "Rp. " . number_format($hasil) ?></strong></p>
    <p><strong>Nilai Estimasi Hasil per Bulan: <?php echo "Rp. " . number_format($hasil_per_bulan) ?></strong></p>
    <?php
        if (!empty($_POST['proses'])) {
        $nominal = $_POST['nominal'];
        $jangka_waktu = $_POST['jangka_waktu'];
        $rate = [1 => 4,91, 3 => 6,37, 6 => 6,77, 12 => 7,83];
        $rate = $rate[$jangka_waktu];

        $hasil = ($nominal * ($rate / 100)) / 12 * $jangka_waktu;
        $hasil_per_bulan = $hasil / $jangka_waktu;
        }
    ?>
    <?php else : ?>
        <p>Tidak ada</p>
    <?php endif; ?>