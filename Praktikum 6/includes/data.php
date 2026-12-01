<?php

// Data Pengguna : Password yang disimpan dalam bentuk hash, bukan teks asli
//Akun latihan : admin/berto123 dan berto /malus123

$pengguna = [
    "admin" => [
        "nama" => "Admin Toko",
        "password" => '$2y$10$CFcC6XT1l9Y/n8H5ecfYM.fAXLZP.LMCG5X2gpro.uELPTHF4ZkjC',
    ],
    "Berto" => [
        "nama" => "Berto Malus",
        "password" => '$2y$10$VxiQ2svlUUiXQnSIHCpg9ettyW.CTmRS2vS8PUqt0LMke.GaBLGAG',
    ],
];


// Nama toko
$namaToko = "Mini Toko";

// Data produk
$produk = [
    "P001" => [
        "nama" => "Laptop",
        "harga" => 7500000,
        "diskon" => 10,
        "stok" => 5,
        "ikon" => "💻",
    ],

    "P002" => [
        "nama" => "Mouse",
        "harga" => 150000,
        "diskon" => 5,
        "stok" => 10,
        "ikon" => "🖱️",
    ],

    "P003" => [
        "nama" => "Keyboard",
        "harga" => 350000,
        "diskon" => 0,
        "stok" => 8,
        "ikon" => "⌨️",
    ],
];