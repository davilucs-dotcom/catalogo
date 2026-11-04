<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/config/database.php';

$username = $argv[1] ?? '';
$password = getenv('ADMIN_PASSWORD') ?: '';
if ($username === '' || strlen($username) > 80 || strlen($password) < 12) {
    fwrite(STDERR, "Uso: defina ADMIN_PASSWORD (mínimo 12 caracteres) e execute php create-admin.php <usuario>\n");
    exit(1);
}

$statement = database()->prepare('INSERT INTO admins (username, password_hash) VALUES (:username, :password_hash)');
$statement->execute([
    'username' => $username,
    'password_hash' => password_hash($password, PASSWORD_DEFAULT),
]);
fwrite(STDOUT, "Administrador criado com sucesso.\n");
