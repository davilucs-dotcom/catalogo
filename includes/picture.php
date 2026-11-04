<?php
declare(strict_types=1);

function picture(string $name, string $alt, array $options = []): string
{
    if (!preg_match('/\A[a-z0-9-]+\z/', $name)) {
        throw new InvalidArgumentException('Nome de imagem inválido.');
    }

    $base = 'assets/images/' . $name;
    $width = max(1, (int) ($options['width'] ?? 900));
    $height = max(1, (int) ($options['height'] ?? 1200));
    $sizes = e((string) ($options['sizes'] ?? '(max-width: 650px) 100vw, 33vw'));
    $class = isset($options['class']) ? ' class="' . e((string) $options['class']) . '"' : '';
    $loading = ($options['loading'] ?? 'lazy') === 'eager' ? 'eager' : 'lazy';
    $priority = !empty($options['priority']) ? ' fetchpriority="high"' : '';

    return '<picture>'
        . '<source type="image/webp" srcset="' . e($base) . '.webp" sizes="' . $sizes . '">'
        . '<img src="' . e($base) . '.jpg" alt="' . e($alt) . '" width="' . $width . '" height="' . $height . '"'
        . ' loading="' . $loading . '" decoding="async"' . $priority . $class . '>'
        . '</picture>';
}
