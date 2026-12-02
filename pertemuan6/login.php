<?php
require_once __DIR__ . '/includes/awal.php';

if (isset($_SESSION["pengguna"])) {
    pindahKe("index.php");
}

$judulHalaman = "Login";
$halamanAktif = "";
$error = "";
$username = $_COOKIE["ingat_username"] ?? "";
$ingatUsername = isset($_COOKIE["ingat_username"]);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $ingatUsername = isset($_POST["ingat"]);

    $akun = $pengguna[$username] ?? null;

    if ($akun !== null && password_verify($password, $akun["password"])) {
        session_regenerate_id(true);

        $_SESSION["pengguna"] = [
            "username" => $username,
            "nama" => $akun["nama"]
        ];

        if ($ingatUsername) {
            setcookie("ingat_username", $username, [
                "expires" => time() + (60 * 60 * 24 * 30),
                "path" => "/",
                "samesite" => "Lax"
            ]);
        } else {
            setcookie("ingat_username", "", [
                "expires" => time() - 3600,
                "path" => "/",
                "samesite" => "Lax"
            ]);
        }

        aturFlash("Selamat datang, " . $akun["nama"] . "!");
        pindahKe("index.php");
    }

    $error = "Username atau password salah.";
}

require __DIR__ . '/includes/header.php';
?>

<div class="bg-white rounded-xl shadow p-6 max-w-md mx-auto">
    <h1 class="text-2xl font-bold mb-4">Login Pengguna</h1>

    <?php if ($error !== ""): ?>
        <p class="bg-red-50 text-red-700 border border-red-200 rounded-lg p-3 mb-4 text-sm">
            <?= e($error) ?>
        </p>
    <?php endif; ?>

    <form action="login.php" method="post" class="space-y-4">
        <div>
            <label for="username" class="block text-sm font-semibold mb-1">Username</label>
            <input type="text" id="username" name="username" value="<?= e($username) ?>" required
                   autocomplete="username"
                   class="w-full border border-slate-300 rounded-lg px-3 py-2">
        </div>
        <div>
            <label for="password" class="block text-sm font-semibold mb-1">Password</label>
            <input type="password" id="password" name="password" required autocomplete="current-password"
                   class="w-full border border-slate-300 rounded-lg px-3 py-2">
        </div>
        <label class="flex items-center gap-2 text-sm text-slate-600">
            <input type="checkbox" name="ingat" value="1" <?= $ingatUsername ? "checked" : "" ?>>
            Ingat username saya
        </label>
        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg">
            Masuk
        </button>
    </form>

    <div class="mt-5 rounded-lg bg-slate-50 p-3 text-sm text-slate-600">
        <p class="font-semibold mb-1">Akun latihan</p>
        <p>Admin: <code>admin</code> / <code>rahasia123</code></p>
        <p>Pembeli: <code>ayu</code> / <code>pembeli123</code></p>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
