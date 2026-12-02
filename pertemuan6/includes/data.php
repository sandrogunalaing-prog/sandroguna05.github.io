<?php
// Nama toko
$namaToko = "NusaTech Peripall";

// Data produk periferal PC
$produk = [
    "P01" => [
        "nama" => "VortexSeries Mono 65% Mechanical Keyboard",
        "harga" => 450000,
        "diskon" => 10,
        "stok" => 3,
        "ikon" => "⌨️"
    ],
    "P02" => [
        "nama" => "Logitech G102 Lightsync Gaming Mouse",
        "harga" => 250000,
        "diskon" => 0,
        "stok" => 5,
        "ikon" => "🖱️"
    ],
    "P03" => [
        "nama" => "Razer Gigantus V2 Medium Mousepad",
        "harga" => 150000,
        "diskon" => 5,
        "stok" => 10,
        "ikon" => "🟫"
    ],
    "P04" => [
        "nama" => "Fantech HG11 Captain Gaming Headset",
        "harga" => 320000,
        "diskon" => 0,
        "stok" => 4,
        "ikon" => "🎧"
    ]
];

// Akun latihan. Password disimpan dalam bentuk hash bcrypt.
$pengguna = [
    "admin" => [
        "nama" => "Admin Toko",
        "password" => '$2y$12$DAulQzZYD5euaNSM3.PG1.hHvcU6OYcHUC4pMwi5ajASRAUw1qwou'
    ],
    "ayu" => [
        "nama" => "Putu Ayu",
        "password" => '$2y$12$hSFtveepzhwsK0eIibCgJ.1UTqNQo/ECjpYenmQuVKhWwCyqCTSnS'
    ]
];
