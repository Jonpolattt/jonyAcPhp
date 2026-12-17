<?php
function readProjects(int $userId): array
{
    $rows = query('SELECT project_key AS id, name, files, updated_at AS updatedAt
        FROM projects WHERE user_id=? ORDER BY updated_at DESC', [$userId])->fetchAll();
    foreach ($rows as &$row) {
        $row['files'] = json_decode($row['files'], true);
        $row['updatedAt'] = str_replace(' ', 'T', $row['updatedAt']) . 'Z';
    }
    return $rows;
}

function changeProject(int $userId, array $data, bool $delete): array
{
    $key = value($data, 'id');
    if (!preg_match('/^[a-zA-Z0-9-]{1,64}$/D', $key)) {
        throw new DomainException('Loyiha raqami noto‘g‘ri.');
    }
    if ($delete) {
        query('DELETE FROM projects WHERE user_id=? AND project_key=?', [$userId, $key]);
    } else {
        $name = textField(value($data, 'name'), 'Loyiha nomi', 100);
        $files = [];
        foreach (['html', 'css', 'js'] as $lang) {
            if (!is_string($data['files'][$lang] ?? null)) {
                throw new DomainException('Loyiha fayllari yetishmayapti.');
            }
            $files[$lang] = $data['files'][$lang];
        }
        $json = json_encode($files, JSON_UNESCAPED_UNICODE);
        if (strlen($json) > 1000000) {
            throw new DomainException('Loyiha hajmi 1 MB dan oshmasligi kerak.');
        }
        query('INSERT INTO projects (user_id,project_key,name,files,updated_at) VALUES (?,?,?,?,UTC_TIMESTAMP())
            ON DUPLICATE KEY UPDATE name=VALUES(name), files=VALUES(files), updated_at=UTC_TIMESTAMP()',
            [$userId, $key, $name, $json]);
    }
    return readProjects($userId);
}
