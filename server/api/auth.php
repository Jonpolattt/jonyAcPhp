<?php
require_once __DIR__ . '/../middleware/api.php';
require __DIR__ . '/../app/auth.php';

if ($action === 'logout') {
    $_SESSION = [];
    session_regenerate_id(true);
    respond(true);
}
if ($user) {
    respond(['message' => 'Avval hisobdan chiqing.'], 409);
}
if ($action === 'register') {
    registerUser($data);
    respond(true);
}
if ($action === 'login') {
    respond(['role' => signIn($data)]);
}
unknownAction();
