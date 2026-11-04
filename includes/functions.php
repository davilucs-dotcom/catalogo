<?php
declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function categories(): array
{
    return [
        'alianca-casamento' => 'Alianças de casamento',
        'alianca-noivado' => 'Alianças de noivado',
        'aneis' => 'Anéis',
        'outras-joias' => 'Outras joias',
    ];
}

function materials(): array
{
    return [
        'Ouro 18k' => 'Ouro 18k',
        'Prata' => 'Prata',
    ];
}

function money(?string $value): string
{
    if ($value === null || $value === '') {
        return 'Sob consulta';
    }

    return 'A partir de R$ ' . number_format((float) $value, 2, ',', '.');
}

function whatsapp_number(): string
{
    $number = preg_replace('/\D+/', '', getenv('WHATSAPP_NUMBER') ?: '');
    return $number ?: '5594981131869';
}

function whatsapp_url(string $message): string
{
    return 'https://wa.me/' . whatsapp_number() . '?text=' . rawurlencode($message);
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(): void
{
    $submitted = $_POST['csrf_token'] ?? '';
    if (!is_string($submitted) || !hash_equals(csrf_token(), $submitted)) {
        http_response_code(419);
        exit('Sua sessão expirou. Volte à página anterior e tente novamente.');
    }
}

function is_admin(): bool
{
    return isset($_SESSION['admin_id']);
}

function require_admin(): void
{
    if (!is_admin()) {
        header('Location: login.php');
        exit;
    }
}

function redirect(string $location): void
{
    header('Location: ' . $location);
    exit;
}

function product_image(?string $image): string
{
    return $image ?: 'https://images.unsplash.com/photo-1605100804763-247f67b3557e?auto=format&fit=crop&w=900&q=85';
}

function save_uploaded_image(array $file): string
{
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Não foi possível enviar a imagem. Tente novamente.');
    }
    if (($file['size'] ?? 0) > 5 * 1024 * 1024) {
        throw new RuntimeException('A imagem deve ter no máximo 5 MB.');
    }
    $temporaryPath = $file['tmp_name'] ?? '';
    if (!is_string($temporaryPath) || !is_uploaded_file($temporaryPath)) {
        throw new RuntimeException('O arquivo enviado não pôde ser validado.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($temporaryPath);
    $mimeLoaders = [
        'image/jpeg' => 'imagecreatefromjpeg',
        'image/png' => 'imagecreatefrompng',
        'image/webp' => 'imagecreatefromwebp',
    ];
    if (!isset($mimeLoaders[$mime])) {
        throw new RuntimeException('Use uma imagem JPEG, PNG ou WebP.');
    }
    if (!function_exists('imagewebp') || !function_exists($mimeLoaders[$mime])) {
        throw new RuntimeException('Ative o suporte a GD e WebP na configuração do PHP para enviar imagens.');
    }

    $imageInfo = getimagesize($temporaryPath);
    if ($imageInfo === false || $imageInfo['mime'] !== $mime) {
        throw new RuntimeException('O arquivo enviado não é uma imagem válida.');
    }
    $width = (int) $imageInfo[0];
    $height = (int) $imageInfo[1];
    if ($width < 1 || $height < 1 || $width * $height > 12000000) {
        throw new RuntimeException('A imagem deve ter no máximo 12 megapixels.');
    }

    $source = $mimeLoaders[$mime]($temporaryPath);
    if ($source === false) {
        throw new RuntimeException('Não foi possível processar a imagem enviada.');
    }

    $scale = min(1, 1200 / max($width, $height));
    $targetWidth = max(1, (int) round($width * $scale));
    $targetHeight = max(1, (int) round($height * $scale));
    $resized = imagecreatetruecolor($targetWidth, $targetHeight);
    if ($resized === false) {
        imagedestroy($source);
        throw new RuntimeException('Não foi possível preparar a imagem enviada.');
    }

    imagealphablending($resized, false);
    imagesavealpha($resized, true);
    imagefill($resized, 0, 0, imagecolorallocatealpha($resized, 0, 0, 0, 127));
    $resampled = imagecopyresampled($resized, $source, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height);
    imagedestroy($source);
    if (!$resampled) {
        imagedestroy($resized);
        throw new RuntimeException('Não foi possível redimensionar a imagem enviada.');
    }

    $filename = bin2hex(random_bytes(16)) . '.webp';
    $destination = __DIR__ . '/../uploads/' . $filename;
    try {
        if (!imagewebp($resized, $destination, 82)) {
            if (is_file($destination)) {
                unlink($destination);
            }
            throw new RuntimeException('Não foi possível converter a imagem para WebP.');
        }
    } finally {
        imagedestroy($resized);
    }
    $fileSize = is_file($destination) ? filesize($destination) : false;
    if ($fileSize === false || $fileSize === 0) {
        if (is_file($destination)) {
            unlink($destination);
        }
        throw new RuntimeException('Não foi possível salvar a imagem convertida.');
    }

    return 'uploads/' . $filename;
}

function upload_product_image(array $file, ?string $current = null): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return $current;
    }

    return save_uploaded_image($file);
}

function upload_product_gallery(array $files): array
{
    if (!isset($files['name']) || !is_array($files['name'])) {
        return [];
    }

    $saved = [];
    try {
        foreach ($files['name'] as $index => $name) {
            $error = $files['error'][$index] ?? UPLOAD_ERR_NO_FILE;
            if ($error === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            $saved[] = save_uploaded_image([
                'name' => $name,
                'type' => $files['type'][$index] ?? '',
                'tmp_name' => $files['tmp_name'][$index] ?? '',
                'error' => $error,
                'size' => $files['size'][$index] ?? 0,
            ]);
        }
    } catch (Throwable $exception) {
        foreach ($saved as $path) {
            $file = __DIR__ . '/../' . $path;
            if (is_file($file)) {
                unlink($file);
            }
        }
        throw $exception;
    }

    return $saved;
}

function delete_uploaded_images(array $paths): void
{
    foreach ($paths as $path) {
        if (is_string($path) && preg_match('~^uploads/[a-f0-9]{32}\.(jpg|png|webp)$~', $path)) {
            $file = __DIR__ . '/../' . $path;
            if (is_file($file)) {
                unlink($file);
            }
        }
    }
}
