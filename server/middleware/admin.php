<?php
require_once __DIR__ . '/auth.php';
requireLogin($user, 'admin/');
if ($user['role'] !== 'admin') {
    http_response_code(403);
    exit('Admin huquqi talab qilinadi.');
}
