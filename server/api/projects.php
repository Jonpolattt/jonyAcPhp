<?php
require_once __DIR__ . '/../middleware/api.php';
require __DIR__ . '/../app/projects.php';

if (!in_array($action, ['saveProject', 'deleteProject'], true)) {
    unknownAction();
}
respond(changeProject($id, $data, $action === 'deleteProject'));
