<?php
date_default_timezone_set('Asia/Tashkent');
set_exception_handler(function (Throwable $error): void {
    error_log((string) $error);
    http_response_code(500);
    if (defined('JSON_API')) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['message'=>'Xizmatda xatolik yuz berdi.'],JSON_UNESCAPED_UNICODE);
        return;
    }
    echo 'Xizmatda xatolik yuz berdi. Keyinroq qayta urinib ko‘ring.';
});
require __DIR__ . '/../config/db.php';
session_name('JONYACSESSID');
$options = [
    'use_strict_mode' => 1, 'cookie_httponly' => true,
    'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
];
if (PHP_VERSION_ID >= 70300) {
    $options['cookie_samesite'] = 'Lax';
}
session_start($options);
header('Cache-Control: no-store');
$_SESSION['csrf'] = $_SESSION['csrf'] ?? bin2hex(random_bytes(32));
$user = isset($_SESSION['user_id'])
    ? query('SELECT id,name,email,role,github,created_at AS createdAt FROM users WHERE id=?', [$_SESSION['user_id']])->fetch() ?: null
    : null;

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function rawValue(array $data, string $field): string
{
    return is_string($data[$field] ?? null) ? $data[$field] : '';
}
function value(array $data, string $field): string
{
    return trim(rawValue($data, $field));
}
function textField(string $input, string $label, int $max, bool $optional = false): string
{
    if (($input === '' && !$optional) || strlen($input) > $max * 4 || !preg_match('//u', $input)
        || preg_match_all('/./us', $input) > $max || strpos($input, "\0") !== false) {
        throw new DomainException($label . ' maydonini tekshiring (ko‘pi bilan ' . $max . ' belgi).');
    }
    return $input;
}
function emailField(string $input): string
{
    if (strlen($input) > 191 || !filter_var($input, FILTER_VALIDATE_EMAIL)) {
        throw new DomainException('Email manzilini tekshiring.');
    }
    return strtolower($input);
}
function passwordHash(string $password): string
{
    if (strlen($password) < 8 || strlen($password) > 72 || strpos($password, "\0") !== false) {
        throw new DomainException('Parol uzunligi 8–72 bayt bo‘lishi kerak.');
    }
    return password_hash($password, PASSWORD_DEFAULT);
}
function recordId(string $input): int
{
    $id = filter_var($input, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 4294967295]]);
    if ($id === false) {
        throw new DomainException('Yozuv identifikatori noto‘g‘ri.');
    }
    return $id;
}
function csrfField(): string
{
    return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}
function verifyCsrf(): void
{
    if (!hash_equals($_SESSION['csrf'], value($_POST, 'csrf'))) {
        http_response_code(403);
        exit('So‘rov tasdiqlanmadi. Sahifani yangilang.');
    }
}
function redirect(string $target): void
{
    header('Location: ' . $target, true, 303);
    exit;
}
