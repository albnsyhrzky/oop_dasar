<?php
class Pegawai {
    public $nama;

    public function tampilkanData() {
        echo "Nama Pegawai: $this->nama<br>";
    }
}

class Manajer extends Pegawai {
    public $departemen;

    
    public function tampilkanData() {
        echo "Nama Manajer: $this->nama<br>";
        echo "Departemen: $this->departemen<br>";
    }
}

$pegawai = new Pegawai();
$pegawai->nama = "Budi";
$pegawai->tampilkanData();

echo "<br>";

$manajer = new Manajer();
$manajer->nama = "Andi";
$manajer->departemen = "Keuangan";
$manajer->tampilkanData();
?>
