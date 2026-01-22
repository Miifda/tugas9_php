<?php

class Mobil {
    // Property
    public $merk;

    // Method untuk menampilkan info
    public function infoMobil() {
        return "Mobil ini bermerk: " . $this->merk;
    }
}

// 1. Membuat objek pertama
$mobil1 = new Mobil();
$mobil1->merk = "Toyota";

// 2. Membuat objek kedua
$mobil2 = new Mobil();
$mobil2->merk = "Honda";

// 3. Menampilkan informasi masing-masing objek
echo $mobil1->infoMobil(); 
echo "<br>";
echo $mobil2->infoMobil();

?>