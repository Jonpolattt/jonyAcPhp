<?php
// Faqat kompyuter terminalidan mavjud hisobni administrator qilish.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require __DIR__ . '/../config/db.php';
$email = trim($argv[1] ?? '');
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit("Emailni kiriting.\n");
}
$changed = query("UPDATE users SET role='admin' WHERE email=? AND role='user'", [$email]);
echo $changed->rowCount() ? "Admin tayinlandi.\n" : "Hisob mavjud emas yoki allaqachon admin.\n";
