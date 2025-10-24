<?php
class mahasiswa_1
{
    public $nama;
    public $umur;

    public function __construct($name, $usia)
    {
        $this->nama = $name;
        $this->umur = $usia;
    }

   // public function setNama($nama)
   // {
   //    $this->nama = $nama;
   // }
    public function getNama()
    {
        return $this->nama;
    }
   // public function setUmur($umur)
   // {
   //     $this->umur = $umur;
   // }
    public function getUmur()
    {
        return $this->umur;
    }
}

$mhs1 = new mahasiswa_1('Sinta<br>', 23);
echo $mhs1->getNama();
echo $mhs1->getUmur();