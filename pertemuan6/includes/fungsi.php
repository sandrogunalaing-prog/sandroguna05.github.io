<?php
// Mengamankan teks sebelum ditampilkan ke HTML.
function e(string $teks): string
{
    return htmlspecialchars($teks, ENT_QUOTES, 'UTF-8');
}

// Mengubah angka menjadi format Rupiah.
function formatRupiah(float|int $angka): string
{
    return "Rp " . number_format($angka, 0, ',', '.');
}

// Menghitung harga setelah diskon produk.
function hargaSetelahDiskon(float|int $harga, float|int $diskon): float|int
{
    return $harga - ($harga * ($diskon / 100));
}

// Menghitung diskon tambahan berdasarkan total belanja.
function diskonBelanja(float|int $totalBelanja): float|int
{
    if ($totalBelanja >= 500000) {
        return $totalBelanja * 0.10;
    } elseif ($totalBelanja >= 200000) {
        return $totalBelanja * 0.05;
    }

    return 0;
}

// Mengalihkan pengguna ke halaman lain.
function pindahKe(string $alamat): void
{
    header("Location: " . $alamat);
    exit;
}

// Menyimpan pesan sementara (flash message).
function aturFlash(string $pesan, string $jenis = "sukses"): void
{
    $_SESSION["flash"] = [
        "pesan" => $pesan,
        "jenis" => $jenis
    ];
}

// Mengambil pesan flash, kemudian menghapusnya.
function ambilFlash(): ?array
{
    $flash = $_SESSION["flash"] ?? null;
    unset($_SESSION["flash"]);

    return $flash;
}

// Memastikan pengguna sudah login.
function wajibLogin(): void
{
    if (!isset($_SESSION["pengguna"])) {
        aturFlash("Silakan login terlebih dahulu.", "gagal");
        pindahKe("login.php");
    }
}

// Menghitung jumlah seluruh unit barang di keranjang.
function jumlahDiKeranjang(): int
{
    return array_sum($_SESSION["keranjang"] ?? []);
}
