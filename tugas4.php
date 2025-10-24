<?php
class Matakuliah {
    public $nama;
}

class Dosen {
    public $nama;
    public $alamat;
    public $matkul; 
}

$mk = new Matakuliah();
$mk->nama = "Pemrograman Web";

$dosen = new Dosen();
$dosen->nama = "Pak Budi";
$dosen->alamat = "Jakarta";
$dosen->matkul = $mk; 

echo "Nama Dosen: $dosen->nama<br>";
echo "Alamat: $dosen->alamat<br>";
echo "Mengajar Mata Kuliah: " . $dosen->matkul->nama;
?>
