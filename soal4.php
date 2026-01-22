<?php

class User {
    // Property
    public $username;

    // Method Setter: Untuk mengubah/mengisi nilai username
    public function setUsername($usernameBaru) {
        $this->username = $usernameBaru;
    }

    // Method Getter: Untuk mengambil/menampilkan nilai username
    public function getUsername() {
        return $this->username;
    }
}

// 1. Membuat objek User
$user1 = new User();

// 2. Mengubah nilai username menggunakan method setUsername
$user1->setUsername("budi_ganteng");

// 3. Menampilkan nilai username menggunakan method getUsername
echo "Username saat ini adalah: " . $user1->getUsername();

echo "<br>";

// Mencoba mengubah lagi
$user1->setUsername("budi_developer");
echo "Username setelah diubah: " . $user1->getUsername();

?>