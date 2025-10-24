<?php
class Laptop {
    private $merk;

    public function setMerk($merk) {
        $this->merk = $merk;
    }

    public function getMerk() {
        return $this->merk;
    }
}

$laptop = new Laptop();
$laptop->setMerk("Asus");

echo "Merk Laptop: " . $laptop->getMerk();
?>
