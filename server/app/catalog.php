<?php
// Uchta so‘rov bilan kurs → modul → dars daraxtini yig‘amiz.
function courseCatalog(): array
{
    $lessons = [];
    foreach (query('SELECT * FROM lessons ORDER BY id') as $row) {
        $lessons[$row['module_id']][] = [
            'id' => (string) $row['id'],
            'title' => $row['title'],
            'duration' => $row['duration'],
            'practice' => $row['practice'],
            'video' => ['youtube' => $row['youtube']],
        ];
    }

    $modules = [];
    foreach (query('SELECT * FROM modules ORDER BY id') as $row) {
        $modules[$row['course_id']][] = [
            'id' => (string) $row['id'],
            'title' => $row['title'],
            'lessons' => $lessons[$row['id']] ?? [],
        ];
    }

    $courses = [];
    foreach (query('SELECT * FROM courses ORDER BY id') as $row) {
        $parts = $modules[$row['id']] ?? [];
        $hasLessons = array_filter(array_column($parts, 'lessons'));
        $courses[] = [
            'id' => $row['slug'],
            'title' => $row['title'],
            'level' => $row['level'],
            'category' => $row['category'],
            'status' => $hasLessons ? $row['status'] : 'tez-kunda',
            'description' => $row['description'],
            'cardDescription' => $row['card_description'],
            'topics' => $row['topics'],
            'outcomes' => array_map('trim', explode('|', $row['outcomes'])),
            'art' => array_intersect_key($row, array_flip(['glyph', 'caption', 'label'])),
            'modules' => $parts,
        ];
    }
    return $courses;
}

function repositories(): array
{
    $rows = query('SELECT r.slug,r.name,r.kind,r.stack,r.description,c.slug AS course
        FROM repositories r LEFT JOIN courses c ON c.id=r.course_id ORDER BY r.id')->fetchAll();
    foreach ($rows as &$row) {
        $row['stack'] = array_map('trim', explode(',', $row['stack']));
    }
    return $rows;
}
