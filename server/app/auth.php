<?php
function registerUser(array $data): void
{
    $name = textField(value($data, 'name'), 'Ism', 80);
    $email = emailField(value($data, 'email'));
    $hash = passwordHash(rawValue($data, 'password'));
    try {
        query('INSERT INTO users (name,email,password) VALUES (?,?,?)', [$name, $email, $hash]);
    } catch (PDOException $error) {
        if (($error->errorInfo[1] ?? null) !== 1062) {
            throw $error;
        }
        throw new DomainException('Bu email bilan hisob mavjud.');
    }
}

function signIn(array $data): string
{
    $account = query('SELECT id,password,role FROM users WHERE email=?',
        [emailField(value($data, 'email'))])->fetch();
    $password = rawValue($data, 'password');
    if (!$account || strlen($password) > 72 || strpos($password, "\0") !== false
        || !password_verify($password, $account['password'])) {
        throw new DomainException('Email yoki parol noto‘g‘ri.');
    }
    session_regenerate_id(true);
    $_SESSION = ['user_id' => $account['id'], 'csrf' => bin2hex(random_bytes(32))];
    return $account['role'];
}

function saveProfile(array $user, array $data): array
{
    $name = textField(value($data, 'name'), 'Ism', 80);
    $github = value($data, 'github');
    if ($github !== '' && !preg_match('/^[a-z0-9](?:[a-z0-9-]{0,37}[a-z0-9])?$/iD', $github)) {
        throw new DomainException('GitHub nomini tekshiring.');
    }
    query('UPDATE users SET name=?,github=? WHERE id=?', [$name, $github, $user['id']]);
    return array_merge($user, compact('name', 'github'));
}

function changePassword(int $userId, array $data): void
{
    $hash = query('SELECT password FROM users WHERE id=?', [$userId])->fetchColumn();
    if (!password_verify(rawValue($data, 'current'), $hash)) {
        throw new DomainException('Joriy parol noto‘g‘ri.');
    }
    query('UPDATE users SET password=? WHERE id=?', [passwordHash(rawValue($data, 'next')), $userId]);
    session_regenerate_id(true);
}
