<?php
class mahasiswa1
{
    public $nama;
    public $umur;

    public function setNama($nama)
    {
        $this->nama = $nama;
    }
    public function getNama()
    {
        return $this->nama;
    }
    public function setUmur($umur)
    {
        $this->umur = $umur;
    }
    public function getUmur()
    {
        return $this->umur;
    }
}
$variable = new mahasiswa1();
$variable->setNama('Nigga<br>');
echo $variable->getNama();

$variable->setUmur(80);
echo $variable->getUmur();