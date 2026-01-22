<?php

class Mahasiswa {
    // Property
    public $nama;

    // Method untuk menampilkan nama
    public function tampilkanNama() {
        return "Nama mahasiswa ini adalah: " . $this->nama;
    }
}

// Membuat objek dari class Mahasiswa
$mahasiswa1 = new Mahasiswa();

// Mengisi property nama
$mahasiswa1->nama = "Budi Santoso";

// Memanggil method tampilkanNama
echo $mahasiswa1->tampilkanNama();

?>