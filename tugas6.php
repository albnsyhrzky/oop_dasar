<?php
class Produk {
    public $nama;
    protected $harga;
    private $stock;

    public function __construct($nama, $harga, $stock) {
        $this->nama = $nama;
        $this->harga = $harga;
        $this->stock = $stock;
    }

    public function getStock() {
        return $this->stock;
    }

    public function getHarga() {
        return $this->harga;
    }
}

class Elektronik extends Produk {
    public function tampilkanInfo() {
        echo "Nama: $this->nama<br>";
        echo "Harga: $this->harga<br>"; 
    }
}

$produk = new Produk("Laptop", 6500000, 50);
echo "Akses dari objek:<br>";
echo "Nama: $produk->nama<br>";       
echo "Harga: " . $produk->getHarga() . "<br>"; 
echo "Stock: " . $produk->getStock() . "<br><br>"; 

$elek = new Elektronik("TV", 500000, 20);
echo "Akses dari turunan (Elektronik):<br>";
$elek->tampilkanInfo(); 
?>
