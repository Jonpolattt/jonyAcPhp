<?php
require_once __DIR__ . '/../middleware/api.php';
require __DIR__ . '/../app/learning.php';

if ($action === 'lesson') {
    respond(recordLesson($id, $data));
}
if ($action === 'reset') {
    query('DELETE FROM lesson_progress WHERE user_id=?', [$id]);
    respond(readProgress($id));
}
unknownAction();
