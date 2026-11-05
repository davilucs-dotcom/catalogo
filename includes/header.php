<?php
$pageTitle = $pageTitle ?? 'Alma Joias | Feitas para a sua história';
$pageDescription = $pageDescription ?? 'Joias artesanais feitas sob encomenda, com transparência e a possibilidade de transformar seu ouro em uma nova história.';
$siteName = 'Alma Joias';
$requestHost = $_SERVER['HTTP_HOST'] ?? 'localhost';
if (!preg_match('/\A[a-zA-Z0-9.:[\]-]+\z/', $requestHost)) {
    $requestHost = 'localhost';
}
$isHttps = !empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off';
$remoteAddress = $_SERVER['REMOTE_ADDR'] ?? '';
$trustedProxyAddresses = array_filter(array_map('trim', explode(',', getenv('TRUSTED_PROXY_IPS') ?: '')));
if (!$isHttps && is_string($remoteAddress) && in_array($remoteAddress, $trustedProxyAddresses, true)) {
    $forwardedProto = $_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '';
    if (is_string($forwardedProto)) {
        $isHttps = strtolower(trim(explode(',', $forwardedProto)[0])) === 'https';
    }
}
$scheme = $isHttps ? 'https' : 'http';
$basePath = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
$baseUrl = $scheme . '://' . $requestHost . ($basePath === '/' || $basePath === '.' ? '' : rtrim($basePath, '/')) . '/';
$ogImage = $ogImage ?? 'assets/images/joia-07-aliancas.jpg';
$ogImageUrl = preg_match('/\Ahttps?:\/\//i', $ogImage) ? $ogImage : $baseUrl . ltrim($ogImage, '/');
$cssVersion = (string) filemtime(__DIR__ . '/../assets/css/style.css');
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta name="theme-color" content="#f8f6f1">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="pt_BR">
    <meta property="og:site_name" content="<?= e($siteName) ?>">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($pageDescription) ?>">
    <meta property="og:image" content="<?= e($ogImageUrl) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <title><?= e($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400;1,500&display=swap">
    <link rel="stylesheet" href="assets/css/style.css?v=<?= e($cssVersion) ?>">
</head>
<body class="<?= e($bodyClass ?? '') ?>">
<a class="skip-link" href="#conteudo">Pular para o conteúdo</a>
<div class="announcement-bar"><span>Joias feitas sob encomenda</span><span aria-hidden="true">·</span><span>Ouro 18k, prata e atendimento pelo WhatsApp</span></div>
<header class="site-header">
    <a class="brand" href="index.php" aria-label="Alma Joias, página inicial">
        <span class="brand-mark" aria-hidden="true">A</span>
        <span>alma<span class="brand-light"> joias</span><small>FEITAS PARA A SUA HISTÓRIA</small></span>
    </a>
    <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-nav" aria-label="Abrir menu">
        <span></span><span></span>
    </button>
    <nav class="site-nav" id="site-nav">
        <a href="index.php">Início</a>
        <a href="catalogo.php">Catálogo</a>
        <a href="catalogo.php?categoria=alianca-casamento">Alianças</a>
        <a href="catalogo.php?categoria=aneis">Anéis</a>
        <a href="index.php#nosso-processo">Nosso processo</a>
        <a class="nav-contact" href="<?= e(whatsapp_url('Olá! Gostaria de conversar sobre uma joia sob encomenda.')) ?>" target="_blank" rel="noopener noreferrer">Fale com uma especialista <span aria-hidden="true">↗</span></a>
    </nav>
</header>
<main id="conteudo">
