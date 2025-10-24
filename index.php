<?php 
require_once "koneksi.php";
require_once "classes/mobil.php";
require_once "classes/motor.php";

if (isset($_POST['simpan'])) {
    $jenis = $_POST['jenis'];
    $merk = $_POST['merk'];
    $warna = $_POST['warna'];
    
    if ($jenis === "mobil") {
        $jumlah_pintu = $_POST['jumlah_pintu'];
        $mobil = new Mobil($merk, $warna, $jumlah_pintu);
        $merkMobil = $mobil->getMerk();
        $warnaMobil = $mobil->getMerk();
        $jmlPMobil = $mobil->getMerk();
        $insert = mysqli_query($_koneksi, "INSERT INTO kendaraan (jenis, merk, warna, jumlah_pintu) VALUES ('$jenis', '$merkMobil', '$warnaMobil', '$jmlPintu')");
    } else {
      $jenis_motor = $_POST ['jenis_motor'];
      $motor        = new motor ($merk, $warna, $jenis_motor);
      $merkMotor    = $motor->getMerk();
      $warnaMotor   = $motor->getWarna();
      $jenisMotor   = $motor->getJenisMotor();
      $insert       = mysqli_query($_koneksi, "INSERT INTO kendaraan (jenis, merk, warna, jenis_motor) VALUES ('$jenis', '$merkMotor', '$warnaMotor', '$jenisMotor')");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h2>Input Kendaraan</h2>
    <form action="" method="post">
        <label>Jenis:</label><br>
        <select name="jenis" onchange="cariJenis(this.value)" required>
            <option value="">-PILIH JENIS</option>
            <option value="Mobil">Mobil</option>
            <option value="Motor">Motor</option>
        </select><br><br>
        <label>Merk:</label><br>
        <input type="text" name="merk"><br><br>
        <label>Warna:</label><br>
        <input type="text" name="warna" ><br><br>

        <div id="mobilInput" style="display: none;">
            <label>Jumlah Pintu:</label><br>
            <input type="text" name="jumlah_pintu" >
        </div>

        <div id="motorInput" style="display: none;">
            <label>Jenis Motor:</label>
            <input type="text" name="jenis_motor">
        </div>

        <button type="submit" name="simpan">Simpan</button>
    </form>
    <script>
        function cariJenis(value) {
            document.querySelector('#mobilInput').style.display = value === "Mobil" ? 'block' : "none";

            document.querySelector('#motorInput').style.display = value === "Motor" ? 'block' : "none";
        }
    </script>
</body>
</html>