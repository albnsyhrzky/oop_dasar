<?php
class Lingkaran {
    public $jari2;
    

    public function luas() {
        return M_PI * $this->jari2 * $this->jari2;
    }
}
   

$lingkaran1 = new Lingkaran();
$lingkaran1->jari2 = 7;


echo "Jari-jari lingkaran: " . $lingkaran1->jari2 . "<br>";
echo "Luas lingkaran: " . $lingkaran1->luas();
?>

