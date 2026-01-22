<?php

class Buku {
    // Property
    public $judul;
    public $pengarang;

    // Constructor untuk mengisi property secara otomatis
    public function __construct($judulBaru, $pengarangBaru) {
        $this->judul = $judulBaru;
        $this->pengarang = $pengarangBaru;
    }

    // Method untuk menampilkan informasi lengkap buku
    public function infoBuku() {
        return "Buku: " . $this->judul . " | Pengarang: " . $this->pengarang;
    }
}

// Membuat objek sekaligus mengisi data melalui constructor
$buku1 = new Buku("Laskar Pelangi", "Andrea Hirata");
$buku2 = new Buku("Filosofi Teras", "Henry Manampiring");

// Menampilkan info buku
echo $buku1->infoBuku(); 
echo "<br>";
echo $buku2->infoBuku();

?>