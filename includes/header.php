<?php
$pageTitle = $pageTitle ?? 'Alma Joias | Feitas para a sua história';
$pageDescription = $pageDescription ?? 'Joias artesanais feitas sob encomenda, com transparência e a possibilidade de transformar seu ouro em uma nova história.';
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta name="theme-color" content="#f8f6f1">
    <title><?= e($pageTitle) ?></title>
    <link rel="preconnect" href="https://images.unsplash.com">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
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
        <a href="index.php#nosso-processo">Nosso processo</a>
        <a class="nav-contact" href="<?= e(whatsapp_url('Olá! Gostaria de conversar sobre uma joia sob encomenda.')) ?>" target="_blank" rel="noopener noreferrer">Fale com uma especialista <span aria-hidden="true">↗</span></a>
    </nav>
</header>
<main>
