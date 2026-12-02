<?php
require_once __DIR__ . '/includes/awal.php';

wajibLogin();

$judulHalaman = "Keranjang Belanja";
$halamanAktif = "keranjang.php";

$keranjang = $_SESSION["keranjang"] ?? [];
$totalBelanja = 0;

// Bersihkan kode produk yang mungkin sudah tidak tersedia.
foreach ($keranjang as $kode => $jumlah) {
    if (!isset($produk[$kode]) || $jumlah <= 0) {
        unset($keranjang[$kode]);
        continue;
    }

    $hargaAkhir = hargaSetelahDiskon($produk[$kode]["harga"], $produk[$kode]["diskon"]);
    $totalBelanja += $hargaAkhir * $jumlah;
}
$_SESSION["keranjang"] = $keranjang;

$potongan = diskonBelanja($totalBelanja);
$totalBayar = $totalBelanja - $potongan;

require __DIR__ . '/includes/header.php';
?>

<h1 class="text-3xl font-bold mb-6">Keranjang Belanja</h1>

<?php if (count($keranjang) === 0): ?>
    <div class="bg-white rounded-xl shadow p-6 max-w-3xl">
        <p class="mb-4 text-slate-600">Keranjang belanja Anda masih kosong.</p>
        <a href="index.php" class="inline-block bg-blue-600 text-white font-semibold px-4 py-2 rounded-lg hover:bg-blue-700">
            Lihat Katalog
        </a>
    </div>
<?php else: ?>
    <div class="bg-white rounded-xl shadow p-6">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b text-sm text-slate-500">
                        <th class="py-2">Produk</th>
                        <th class="text-center">Jumlah</th>
                        <th class="text-right">Subtotal</th>
                        <th class="text-right py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($keranjang as $kode => $jumlah): ?>
                        <?php $hargaAkhir = hargaSetelahDiskon($produk[$kode]["harga"], $produk[$kode]["diskon"]); ?>
                        <tr class="border-b">
                            <td class="py-3 font-medium">
                                <?= e($produk[$kode]["ikon"]) ?> <?= e($produk[$kode]["nama"]) ?>
                                <p class="text-xs text-slate-500"><?= formatRupiah($hargaAkhir) ?> / item</p>
                            </td>
                            <td class="text-center py-3">
                                <form action="keranjang-aksi.php" method="post" class="inline-flex items-center gap-2">
                                    <input type="hidden" name="kode" value="<?= e($kode) ?>">
                                    <button type="submit" name="aksi" value="kurangi"
                                            class="px-2 py-1 bg-slate-200 hover:bg-slate-300 rounded" aria-label="Kurangi">−</button>
                                    <span class="font-semibold text-sm px-1"><?= e((string)$jumlah) ?></span>
                                    <button type="submit" name="aksi" value="tambah"
                                            class="px-2 py-1 bg-slate-200 hover:bg-slate-300 rounded" aria-label="Tambah">+</button>
                                </form>
                            </td>
                            <td class="text-right py-3 font-semibold">
                                <?= formatRupiah($hargaAkhir * $jumlah) ?>
                            </td>
                            <td class="text-right py-3">
                                <form action="keranjang-aksi.php" method="post">
                                    <input type="hidden" name="kode" value="<?= e($kode) ?>">
                                    <button type="submit" name="aksi" value="hapus" class="text-red-600 hover:text-red-800 text-sm font-semibold">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-6 border-t pt-4 space-y-2 text-sm">
            <p class="flex justify-between text-slate-600">
                <span>Total Belanja</span>
                <span class="font-semibold"><?= formatRupiah($totalBelanja) ?></span>
            </p>
            <?php if ($potongan > 0): ?>
                <p class="flex justify-between text-red-600">
                    <span>Diskon Belanja</span>
                    <span class="font-semibold">− <?= formatRupiah($potongan) ?></span>
                </p>
            <?php endif; ?>
            <p class="flex justify-between text-lg font-bold text-slate-800 border-t pt-2 mt-2">
                <span>Total Bayar</span>
                <span class="text-blue-700"><?= formatRupiah($totalBayar) ?></span>
            </p>
        </div>

        <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
            <form action="keranjang-aksi.php" method="post"
                  onsubmit="return confirm('Yakin ingin mengosongkan keranjang?');">
                <button type="submit" name="aksi" value="kosongkan"
                        class="text-sm text-red-600 hover:underline">Kosongkan Keranjang</button>
            </form>
            <a href="index.php" class="text-sm text-blue-600 hover:underline">← Tambah Produk Lain</a>
        </div>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
