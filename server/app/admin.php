<?php
require __DIR__ . '/bootstrap.php';
require __DIR__ . '/../middleware/admin.php';
require __DIR__ . '/admin-fields.php';

$scope = $section === 'users' ? " AND role='user'" : '';
$columns = 'id,' . implode(',', array_keys($fields)) . ($section === 'users' ? ',role' : '');
$select = "SELECT $columns FROM $section";
$error = '';
$editing = [];
$viewing = isset($_GET['view']);
$row = null;

try {
    if ($viewing) {
        $id = recordId(value($_GET, 'view'));
        $row = query("$select WHERE id=?", [$id])->fetch();
    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verifyCsrf();
        $action = value($_POST, 'action');
        $id = $action === 'create' ? null : recordId(value($_POST, 'id'));
        if ($id) {
            $editing = query("$select WHERE id=?$scope", [$id])->fetch() ?: [];
            if (!$editing) {
                throw new DomainException('Bu yozuvni o‘zgartirish mumkin emas.');
            }
        }
        if ($action === 'delete') {
            query("DELETE FROM $section WHERE id=?$scope", [$id]);
        } elseif ($action === 'create') {
            $values = adminValues($_POST, true);
            $names = implode(',', array_keys($values));
            $marks = implode(',', array_fill(0, count($values), '?'));
            query("INSERT INTO $section ($names) VALUES ($marks)", array_values($values));
        } elseif ($action === 'update') {
            $values = adminValues($_POST, false);
            $set = implode('=?, ', array_keys($values)) . '=?';
            query("UPDATE $section SET $set WHERE id=?$scope", array_merge(array_values($values), [$id]));
        } else {
            throw new DomainException('Amal topilmadi.');
        }
        redirect('/admin/' . $listUrl);
    } elseif (isset($_GET['edit'])) {
        $id = recordId(value($_GET, 'edit'));
        $editing = query("$select WHERE id=?$scope", [$id])->fetch() ?: [];
        if (!$editing) {
            throw new DomainException('Tahrirlash uchun yozuv topilmadi.');
        }
    }
} catch (DomainException $exception) {
    $error = $exception->getMessage();
} catch (PDOException $exception) {
    $messages = [
        1062 => 'Bu manzil band.',
        1451 => 'Avval bog‘langan modullar yoki darslarni boshqa joyga o‘tkazing.',
        1452 => 'Bog‘langan yozuv topilmadi.',
    ];
    $code = $exception->errorInfo[1] ?? null;
    if (!isset($messages[$code])) {
        throw $exception;
    }
    $error = $messages[$code];
}

if ($viewing && !$row) {
    http_response_code(404);
} elseif (!$viewing) {
    $rows = query("$select ORDER BY id DESC")->fetchAll();
}
