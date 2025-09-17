               <!DOCTYPE html>
    <html lang = "id" >
    <head >
    <meta charset = "UTF-8" >
    <title > Form DataPribadi & Kalkulator BMI </title >
    </head >
    <body>

    <?php
    function hitungUmur($tanggal_lahir)
    {
        $lahir    = new DateTime($tanggal_lahir);
        $sekarang = new DateTime();
        $umur     = $sekarang->diff($lahir)->y;
        return $umur;
    }

    function hitungBMI($berat, $tinggi_cm)
    {
        $tinggi_m = $tinggi_cm / 100;
        if ($tinggi_m == 0) {
            return 0;
        }

        return $berat / ($tinggi_m * $tinggi_m);
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nama          = htmlspecialchars($_POST["nama"]);
        $tgl_lahir     = $_POST["tgl_lahir"];
        $jenis_kelamin = $_POST["jenis_kelamin"];
        $tinggi        = floatval($_POST["tinggi"]);
        $berat         = floatval($_POST["berat"]);

        $umur        = hitungUmur($tgl_lahir);
        $bmi         = hitungBMI($berat, $tinggi);
        $bmi_rounded = round($bmi, 2);

        if ($bmi < 18.5) {
            $kategori = "Kurus";
        } elseif ($bmi < 25) {
            $kategori = "Normal";
        } elseif ($bmi < 30) {
            $kategori = "Kelebihan Berat Badan";
        } else {
            $kategori = "Obesitas";
        }
    ?>

    <h2>Hasil Input Data</h2>
    <p><strong>Nama Lengkap:</strong> <?php echo $nama?></p>
    <p><strong>Umur:</strong> <?php echo $umur?> tahun</p>
    <p><strong>Jenis Kelamin:</strong> <?php echo $jenis_kelamin?></p>
    <p><strong>Tinggi Badan:</strong> <?php echo $tinggi?> cm</p>
    <p><strong>Berat Badan:</strong> <?php echo $berat?> kg</p>
    <p><strong>BMI/IMT:</strong> <?php echo $bmi_rounded?> (<?php echo $kategori?>)</p>

    <p><a href="<?php echo $_SERVER['PHP_SELF']?>">Input ulang</a></p>

<?php } else {?>

    <h2>Form Data Pribadi</h2>
    <form method="POST" action="">
        <label>Nama Lengkap:<br>
            <input type="text" name="nama" required>
        </label><br><br>

        <label>Tanggal Lahir:<br>
            <input type="date" name="tgl_lahir" required>
        </label><br><br>

        <label>Jenis Kelamin:<br>
            <select name="jenis_kelamin" required>
                <option value="">Pilih</option>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>
        </label><br><br>

        <label>Tinggi Badan (cm):<br>
            <input type="number" name="tinggi" step="0.1" required>
        </label><br><br>

        <label>Berat Badan (kg):<br>
            <input type="number" name="berat" step="0.1" required>
        </label><br><br>

        <button type="submit">Hitung</button>
    </form>

<?php }?>

</body>
</html>
