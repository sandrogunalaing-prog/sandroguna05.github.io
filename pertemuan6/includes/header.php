<?php
$menu = [
    "index.php" => "Katalog",
    "keranjang.php" => "Keranjang (" . jumlahDiKeranjang() . ")"
];
$flash = ambilFlash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judulHalaman ?? "Beranda") ?> - <?= e($namaToko) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 flex flex-col">
<header class="bg-slate-900 text-white shadow">
    <div class="max-w-6xl mx-auto px-4 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <a href="index.php" class="text-xl font-bold">🛍️ <?= e($namaToko) ?></a>
        <nav class="flex flex-wrap items-center gap-4 text-sm">
            <?php foreach ($menu as $file => $teks): ?>
                <a class="hover:text-blue-300 <?= ($halamanAktif ?? '') === $file ? 'text-blue-300 font-semibold' : '' ?>"
                   href="<?= e($file) ?>"><?= e($teks) ?></a>
            <?php endforeach; ?>

            <?php if (isset($_SESSION["pengguna"])): ?>
                <span>Halo, <?= e($_SESSION["pengguna"]["nama"]) ?></span>
                <form action="logout.php" method="post" class="inline">
                    <button type="submit" class="rounded bg-red-600 px-3 py-1 hover:bg-red-700">Logout</button>
                </form>
            <?php else: ?>
                <a class="rounded bg-blue-600 px-3 py-1 hover:bg-blue-700" href="login.php">Login</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="max-w-6xl w-full mx-auto flex-1 px-4 py-8">
    <?php if ($flash !== null): ?>
        <div class="mb-5 rounded-lg border p-3 <?= ($flash["jenis"] ?? "sukses") === "gagal" ? 'bg-red-50 border-red-200 text-red-700' : 'bg-green-50 border-green-200 text-green-700' ?>">
            <?= e($flash["pesan"] ?? "") ?>
        </div>
    <?php endif; ?>
