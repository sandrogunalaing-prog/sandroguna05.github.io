<?php
// Inisialisasi aplikasi: session, data, dan fungsi.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/data.php';
require_once __DIR__ . '/fungsi.php';
