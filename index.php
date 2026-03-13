<?php
include "Mahasiswa.php"; 

// Objek 1 (Dari materi awal) 
$mahasiswaTI = new Mahasiswa();
$mahasiswaTI->setData('A11.2000.00001', 'Fulan', 'Teknik Informatika');
// LATIHAN NOMOR 1: Membuat 2 objek baru 
// Objek 2
$mahasiswaSI = new Mahasiswa();
$mahasiswaSI->setData('A12.2000.00001', 'Junior', 'Sistem Informasi'); 

// Objek 3
$mahasiswaBaru = new Mahasiswa();
$mahasiswaBaru->setData('A11.2023.12345', 'Budi Utomo', 'Teknik Informatika');

// Menampilkan Hasil
echo "<h3>Data Mahasiswa:</h3>"; 

// Menggunakan method tampilkanData() sesuai latihan nomor 2
$mahasiswaTI->tampilkanData();
$mahasiswaSI->tampilkanData();
$mahasiswaBaru->tampilkanData();

// Menampilkan array menggunakan getData() dan print_r sesuai instruksi awal 