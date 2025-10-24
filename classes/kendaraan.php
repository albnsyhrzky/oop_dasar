<?php 
class Kendaraan {
    protected $warna, $merk;

    public function __construct($merk, $warna)
    {
        $this->warna = $warna;
        $this->merk = $merk;   
    }

    public function getMerk() 
    {
        return $this->merk;
    }
    public function getWarna()
    {
        return $this->warna;
    }
}
?>