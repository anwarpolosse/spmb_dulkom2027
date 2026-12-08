<?php
declare(strict_types=1);
session_start();

define('APP_NAME', 'SPMB Digital - SMK Ma’arif NU 2 Karanglewas');
define('APP_YEAR', '2027/2028');
define('BASE_URL', ''); // Kosongkan jika dipasang di root domain. Contoh: /spmb
define('UPLOAD_DIR', __DIR__ . '/uploads');
define('MAX_UPLOAD', 2 * 1024 * 1024);

$DB_HOST = getenv('DB_HOST') ?: 'localhost';
$DB_NAME = getenv('DB_NAME') ?: 'spmb_smkmaarif';
$DB_USER = getenv('DB_USER') ?: 'root';
$DB_PASS = getenv('DB_PASS') ?: '';

try {
    $pdo = new PDO(
        "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('Koneksi database gagal. Periksa konfigurasi database pada config.php.');
}

if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0750, true);
}

function e(?string $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function verify_csrf(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $sent = $_POST['csrf'] ?? '';
        if (!is_string($sent) || !hash_equals($_SESSION['csrf'] ?? '', $sent)) {
            http_response_code(419); exit('Sesi formulir tidak valid. Muat ulang halaman dan coba kembali.');
        }
    }
}
function setting(PDO $pdo, string $key, string $default = ''): string {
    $q = $pdo->prepare('SELECT setting_value FROM settings WHERE setting_key = ?');
    $q->execute([$key]);
    $v = $q->fetchColumn();
    return $v === false ? $default : (string)$v;
}
function is_admin(): bool {
    return !empty($_SESSION['admin_id']);
}
function require_admin(): void {
    if (!is_admin()) { header('Location: admin-login.php'); exit; }
}
function make_registration_no(PDO $pdo): string {
    $prefix = 'SPMB' . date('y') . date('m');
    for ($i=0; $i<5; $i++) {
        $no = $prefix . strtoupper(bin2hex(random_bytes(3)));
        $q = $pdo->prepare('SELECT id FROM applicants WHERE registration_no = ?');
        $q->execute([$no]);
        if (!$q->fetch()) return $no;
    }
    throw new RuntimeException('Tidak dapat membuat nomor pendaftaran.');
}
