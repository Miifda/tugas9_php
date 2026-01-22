<?php

class PersegiPanjang {
    // Property
    public $panjang;
    public $lebar;

    // Method untuk menghitung luas
    public function hitungLuas() {
        $luas = $this->panjang * $this->lebar;
        return $luas;
    }
}

// 1. Membuat objek dari class PersegiPanjang
$persegi = new PersegiPanjang();

// 2. Mengisi nilai property
$persegi->panjang = 10;
$persegi->lebar = 5;

// 3. Menampilkan hasil luas
echo "Panjang: " . $persegi->panjang . "<br>";
echo "Lebar: " . $persegi->lebar . "<br>";
echo "<b>Luas Persegi Panjang adalah: " . $persegi->hitungLuas() . "</b>";

?>

