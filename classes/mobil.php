<?php 
require_once "kendaraan.php";
class Mobil extends Kendaraan 
{
    private $jumlahPintu;

    public function __construct($merk, $warna, $jumlahPintu)
    {
       // $this->merk = $merk;
       // $this->warna = $warna;
        parent:: __construct($merk, $warna);
        $this->jumlahPintu = $jumlahPintu;
    }
    public function getJmlPintu()
    {
        return $this->jumlahPintu;
    }
}
?>