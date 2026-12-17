<?php
require_once __DIR__ . '/../middleware/api.php';
require __DIR__ . '/../app/auth.php';

if ($action === 'profile') {
    respond(saveProfile($user, $data));
}
if ($action === 'password') {
    changePassword($id, $data);
    respond(true);
}
unknownAction();
