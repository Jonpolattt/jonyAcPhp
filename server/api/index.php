<?php
// Avvalgi /api.php orqali kelgan so‘rovlarni ham qo‘llaymiz.
require_once __DIR__ . '/../middleware/api.php';
$routes = [
    'register' => 'auth', 'login' => 'auth', 'logout' => 'auth',
    'profile' => 'users', 'password' => 'users',
    'lesson' => 'lessons', 'reset' => 'lessons',
    'saveProject' => 'projects', 'deleteProject' => 'projects',
    'catalog' => 'courses',
];
if (!isset($routes[$action])) {
    unknownAction();
}
require __DIR__ . '/' . $routes[$action] . '.php';
