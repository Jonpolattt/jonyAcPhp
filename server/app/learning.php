<?php
function readProgress(int $userId): array
{
    $rows = query('SELECT c.slug, p.lesson_id, p.started_at, p.completed_at
        FROM lesson_progress p JOIN lessons l ON l.id=p.lesson_id
        JOIN modules m ON m.id=l.module_id JOIN courses c ON c.id=m.course_id
        WHERE p.user_id=? ORDER BY p.started_at', [$userId]);
    $started = $completed = [];
    foreach ($rows as $row) {
        $slug = $row['slug'];
        if (!isset($started[$slug])) {
            $started[$slug] = $row['started_at'];
        }
        if ($row['completed_at']) {
            $completed[$slug . ':' . $row['lesson_id']] = $row['completed_at'] . 'Z';
        }
    }
    return ['started' => (object) $started, 'completed' => (object) $completed];
}

function recordLesson(int $userId, array $data): array
{
    $lessonId = recordId(value($data, 'lessonId'));
    $lesson = query("SELECT l.id FROM lessons l JOIN modules m ON m.id=l.module_id
        JOIN courses c ON c.id=m.course_id WHERE l.id=? AND c.slug=? AND c.status='ochiq'",
        [$lessonId, value($data, 'courseId')])->fetch();
    if (!$lesson) {
        throw new DomainException('Dars mavjud emas yoki yopilgan.');
    }

    // Darsni qayta ochish avvalgi natijani o‘chirmaydi.
    query('INSERT INTO lesson_progress (user_id,lesson_id,started_at) VALUES (?,?,UTC_TIMESTAMP())
        ON DUPLICATE KEY UPDATE started_at=started_at', [$userId, $lessonId]);
    if (isset($data['done']) && is_bool($data['done'])) {
        query('UPDATE lesson_progress SET completed_at=IF(?,UTC_TIMESTAMP(),NULL)
            WHERE user_id=? AND lesson_id=?', [(int) $data['done'], $userId, $lessonId]);
    }
    return readProgress($userId);
}
