<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();

$products = database()->query('SELECT id, title, category, material, price_from, is_active, updated_at FROM products ORDER BY updated_at DESC')->fetchAll();
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Painel do ateliê | Alma Joias</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-body">
<header class="admin-header">
    <a class="brand" href="../index.php"><span class="brand-mark">A</span><span>alma<span class="brand-light"> joias</span><small>PAINEL DO ATELIÊ</small></span></a>
    <div><span>Olá, <?= e((string) ($_SESSION['admin_username'] ?? '')) ?></span><form method="post" action="logout.php"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><button class="admin-logout" type="submit">Sair</button></form></div>
</header>
<main class="admin-main">
    <div class="admin-title-row"><div><span class="eyebrow">SEU ATELIÊ, DE UM JEITO SIMPLES</span><h1>Peças do catálogo</h1><p>Adicione criações e mantenha sua vitrine sempre atualizada.</p></div><a class="button button-dark" href="produto-form.php">Adicionar peça <span aria-hidden="true">＋</span></a></div>
    <?php if ($flash): ?><div class="form-success" role="status"><?= e($flash) ?></div><?php endif; ?>
    <div class="admin-table-wrap">
        <?php if ($products): ?>
            <table class="admin-table">
                <thead><tr><th>Peça</th><th>Categoria</th><th>Material</th><th>Preço estimado</th><th>Status</th><th><span class="sr-only">Ações</span></th></tr></thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><strong><?= e($product['title']) ?></strong></td>
                            <td><?= e(categories()[$product['category']] ?? $product['category']) ?></td>
                            <td><?= e($product['material']) ?></td>
                            <td><?= e(money($product['price_from'])) ?></td>
                            <td><span class="status-pill <?= $product['is_active'] ? 'status-active' : '' ?>"><?= $product['is_active'] ? 'Publicado' : 'Oculto' ?></span></td>
                            <td class="admin-actions"><a href="produto-form.php?id=<?= (int) $product['id'] ?>">Editar</a><form method="post" action="produto-delete.php" onsubmit="return confirm('Excluir esta peça do catálogo?')"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int) $product['id'] ?>"><button type="submit">Excluir</button></form></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty-state"><span>◈</span><h2>Seu catálogo começa aqui.</h2><p>Cadastre a primeira peça para apresentá-la na vitrine.</p><a class="button button-dark" href="produto-form.php">Adicionar primeira peça</a></div>
        <?php endif; ?>
    </div>
    <a class="admin-back-link" href="../catalogo.php" target="_blank" rel="noopener noreferrer">Abrir vitrine pública ↗</a>
</main>
</body>
</html>
