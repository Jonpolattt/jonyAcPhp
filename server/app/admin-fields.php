<?php
// Jadval va ustun nomlari faqat shu ro‘yxatdan olinadi.
$sections = [
    'courses' => ['Kurslar', [
        'title' => 'Kurs nomi', 'slug' => 'Manzil (html, css)', 'category' => 'Yo‘nalish',
        'level' => 'Daraja', 'status' => 'Holat', 'card_description' => 'Qisqa tavsif',
        'topics' => 'Mavzular', 'glyph' => 'Belgi', 'label' => 'Muqova sarlavhasi',
        'caption' => 'Muqova izohi', 'description' => 'Tavsif', 'outcomes' => 'Natijalar (| bilan ajrating)',
    ]],
    'modules' => ['Modullar', ['course_id' => 'Kurs', 'title' => 'Modul nomi']],
    'lessons' => ['Darslar', [
        'module_id' => 'Modul', 'title' => 'Dars nomi', 'duration' => 'Davomiyligi (12:30)',
        'practice' => 'Mashq', 'youtube' => 'YouTube ID',
    ]],
    'repositories' => ['Kod manbalari', [
        'name' => 'Nomi', 'slug' => 'GitHub loyiha nomi', 'kind' => 'Turi',
        'course_id' => 'Kurs', 'stack' => 'Texnologiyalar (vergul bilan)', 'description' => 'Tavsif',
    ]],
    'users' => ['Foydalanuvchilar', ['name' => 'Ism', 'email' => 'Email', 'github' => 'GitHub']],
];
$section = value($_GET, 'section');
if (!isset($sections[$section])) {
    $section = 'courses';
}
[$title, $fields] = $sections[$section];
$listFields = array_slice($fields, 0, 4, true);
$listUrl = 'index.php?section=' . $section;
$options = [
    'level' => ['boshlangich' => 'Boshlang‘ich', 'orta' => 'O‘rta'],
    'status' => ['ochiq' => 'Ochiq', 'tez-kunda' => 'Tez kunda'],
    'kind' => ['Loyiha' => 'Loyiha', 'API' => 'API', 'Klon' => 'Klon'],
    'practice' => ['html-basic' => 'HTML', 'html-form' => 'Forma', 'css-flex' => 'Flexbox', 'js-counter' => 'JS hisoblagich'],
];
if (isset($fields['course_id'])) {
    $options['course_id'] = array_column(query('SELECT id,title FROM courses ORDER BY id')->fetchAll(), 'title', 'id');
}
if (isset($fields['module_id'])) {
    $modules = query("SELECT m.id,CONCAT(c.title,' · ',m.title) AS title FROM modules m
        JOIN courses c ON c.id=m.course_id ORDER BY c.id,m.id")->fetchAll();
    $options['module_id'] = array_column($modules, 'title', 'id');
}
$limits = [
    'name' => 80, 'email' => 191, 'github' => 39, 'title' => 120, 'slug' => 60, 'category' => 60,
    'card_description' => 250, 'topics' => 250, 'description' => 4000, 'outcomes' => 2000,
    'glyph' => 30, 'label' => 80, 'caption' => 100, 'youtube' => 11, 'duration' => 8, 'stack' => 250,
];
$optional = ['github', 'practice', 'youtube'];
if ($section === 'repositories') {
    $optional[] = 'course_id';
}

function adminValues(array $data, bool $creating): array
{
    global $fields, $options, $limits, $optional, $section;
    $patterns = [
        'slug' => '/^[a-z0-9][a-z0-9-]*$/D',
        'duration' => '/^[0-9]{1,5}:[0-5][0-9]$/D',
        'youtube' => '/^[a-zA-Z0-9_-]{11}$/D',
        'github' => '/^[a-zA-Z0-9-]{1,39}$/D',
    ];
    $values = [];
    foreach ($fields as $key => $caption) {
        $input = value($data, $key);
        if ($input === '' && in_array($key, $optional, true)) {
            $values[$key] = $key === 'course_id' ? null : '';
        } elseif (isset($options[$key])) {
            if (!isset($options[$key][$input])) {
                throw new DomainException($caption . ' maydonini tanlang.');
            }
            $values[$key] = $input;
        } elseif ($key === 'email') {
            $values[$key] = emailField($input);
        } else {
            if (isset($patterns[$key]) && !preg_match($patterns[$key], $input)) {
                throw new DomainException($caption . ' formatini tekshiring.');
            }
            $values[$key] = textField($input, $caption, $limits[$key]);
        }
    }
    if ($section === 'users' && ($creating || rawValue($data, 'password') !== '')) {
        $values['password'] = passwordHash(rawValue($data, 'password'));
    }
    return $values;
}
