<?php
class Hewan {
    public $nama;
    public $jenis;
}

$hewan1 = new Hewan();
$hewan1->nama = "Singa";
$hewan1->jenis = "Mamalia";

$hewan2 = new Hewan();
$hewan2->nama = "Bebek";
$hewan2->jenis = "Unggas";

echo "Hewan 1: $hewan1->nama - $hewan1->jenis<br>";
echo "Hewan 2: $hewan2->nama - $hewan2->jenis<br><br>";

$dataHewan = [
    ["nama" => $hewan1->nama, "jenis" => $hewan1->jenis],
    ["nama" => $hewan2->nama, "jenis" => $hewan2->jenis]
];

echo "Hewan<br>";
foreach ($dataHewan as $hewan) {
    echo "Nama: {$hewan['nama']}, Jenis: {$hewan['jenis']}<br>";
}
?>
