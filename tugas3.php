<?php
// 1. Class Mahasiswa dengan constructor
class Mahasiswa {
    public $nama;
    public $nim;
    public $semester;
    public $no_hp;

    public function __construct($nama, $nim, $semester, $no_hp) {
        $this->nama = $nama;
        $this->nim = $nim;
        $this->semester = $semester;
        $this->no_hp = $no_hp;
    }
}

// 2. Data mahasiswa dalam array
$data = [
    "nama" => "Andi Saputra",
    "nim" => "2310456789",
    "semester" => 3,
    "no_hp" => "081234567890"
];

// 3. Konversi array ke objek
$mhs = new Mahasiswa($data["nama"], $data["nim"], $data["semester"], $data["no_hp"]);

// 4. Tampilkan data mahasiswa
echo "Nama: $mhs->nama<br>";
echo "NIM: $mhs->nim<br>";
echo "Semester: $mhs->semester<br>";
echo "No HP: $mhs->no_hp";
?>
