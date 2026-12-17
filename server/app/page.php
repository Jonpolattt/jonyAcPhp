<?php
require __DIR__ . '/bootstrap.php';
require __DIR__ . '/catalog.php';
require __DIR__ . '/learning.php';
require __DIR__ . '/projects.php';

require __DIR__ . '/../middleware/auth.php';

$public = in_array($page, ['index', 'kirish', 'royxat'], true);
if (!$public) {
    $next = $page . '.php' . (empty($_SERVER['QUERY_STRING']) ? '' : '?' . $_SERVER['QUERY_STRING']);
    requireLogin($user, $next);
}
$state = [
    'csrf' => $_SESSION['csrf'],
    'user' => $user,
    'courses' => courseCatalog(),
    'repos' => $page === 'kod-manbasi' ? repositories() : [],
    'progress' => $user ? readProgress($user['id']) : ['started' => [], 'completed' => []],
    'projects' => $page === 'kod-yozish' ? readProjects($user['id']) : [],
];
