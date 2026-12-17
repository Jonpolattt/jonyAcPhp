<?php
define('JSON_API', true);
require __DIR__ . '/../app/bootstrap.php';

function respond($data, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

set_exception_handler(function (Throwable $error): void {
    if ($error instanceof DomainException) {
        respond(['message' => $error->getMessage()], 422);
    }
    error_log((string) $error);
    respond(['message' => 'Xizmatda xatolik yuz berdi.'], 500);
});

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(['message' => 'POST talab qilinadi.'], 405);
}
if (!hash_equals($_SESSION['csrf'], $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '')) {
    respond(['message' => 'Sahifani yangilang.'], 403);
}
$data = json_decode(file_get_contents('php://input'), true);
if (!is_array($data)) {
    respond(['message' => 'So‘rov noto‘g‘ri.'], 400);
}
$action = value($data, 'action');
if (!$user && !in_array($action, ['login', 'register', 'catalog'], true)) {
    respond(['message' => 'Hisobga kiring.'], 401);
}
$id = (int) ($user['id'] ?? 0);
function unknownAction(): void
{
    respond(['message' => 'Amal topilmadi.'], 400);
}
