<?php
declare(strict_types=1);

$environmentFile = dirname(__DIR__) . '/.env';
if (is_file($environmentFile)) {
    $environmentLines = file($environmentFile, FILE_IGNORE_NEW_LINES);
    if ($environmentLines === false) {
        throw new RuntimeException('Não foi possível ler o arquivo .env.');
    }

    foreach ($environmentLines as $lineNumber => $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#') {
            continue;
        }

        if (!preg_match('/\A([A-Z_][A-Z0-9_]*)\s*=\s*(.*)\z/i', $line, $matches)) {
            throw new RuntimeException('Formato inválido no arquivo .env, linha ' . ($lineNumber + 1) . '.');
        }

        $key = $matches[1];
        if (getenv($key) !== false) {
            continue;
        }
        if (array_key_exists($key, $_ENV)) {
            if (is_scalar($_ENV[$key])) {
                putenv($key . '=' . (string) $_ENV[$key]);
            }
            continue;
        }

        $value = trim($matches[2]);
        if (strlen($value) >= 2 && (($value[0] === '"' && substr($value, -1) === '"') || ($value[0] === "'" && substr($value, -1) === "'"))) {
            $value = substr($value, 1, -1);
        } elseif (preg_match('/\s+#/', $value, $comment, PREG_OFFSET_CAPTURE)) {
            $value = rtrim(substr($value, 0, $comment[0][1]));
        }

        putenv($key . '=' . $value);
        $_ENV[$key] = $value;
    }
}

function database(): PDO
{
    static $connection;

    if ($connection instanceof PDO) {
        return $connection;
    }

    $host = getenv('DB_HOST') ?: '127.0.0.1';
    $port = getenv('DB_PORT') ?: '3306';
    $name = getenv('DB_NAME') ?: 'catalogo_joias';
    $user = getenv('DB_USER') ?: 'root';
    $password = getenv('DB_PASS') ?: '';

    $connection = new PDO(
        "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4",
        $user,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );

    return $connection;
}
