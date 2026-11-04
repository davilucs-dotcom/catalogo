<?php
require_once __DIR__ . '/includes/bootstrap.php';

$category = $_GET['categoria'] ?? '';
$material = $_GET['material'] ?? '';
$requestedPage = $_GET['page'] ?? '1';
if (!is_string($requestedPage) || !ctype_digit($requestedPage) || (int) $requestedPage < 1) {
    http_response_code(400);
    exit('Página inválida.');
}
$page = (int) $requestedPage;
$productsPerPage = 12;
$validCategories = array_keys(categories());
$validMaterials = array_keys(materials());
$filters = ['is_active = 1'];
$params = [];

if (in_array($category, $validCategories, true)) {
    $filters[] = 'category = :category';
    $params['category'] = $category;
} else {
    $category = '';
}
if (in_array($material, $validMaterials, true)) {
    $filters[] = 'material = :material';
    $params['material'] = $material;
} else {
    $material = '';
}

$where = implode(' AND ', $filters);
$countStatement = database()->prepare('SELECT COUNT(*) FROM products WHERE ' . $where);
$countStatement->execute($params);
$totalProducts = (int) $countStatement->fetchColumn();
$totalPages = max(1, (int) ceil($totalProducts / $productsPerPage));
if ($page > $totalPages) {
    $page = $totalPages;
    $query = array_filter(
        ['categoria' => $category, 'material' => $material, 'page' => $page > 1 ? $page : ''],
        static fn (string $value): bool => $value !== ''
    );
    header('Location: catalogo.php' . ($query ? '?' . http_build_query($query) : ''));
    exit;
}
$offset = ($page - 1) * $productsPerPage;
$statement = database()->prepare(
    'SELECT id, title, slug, category, material, price_from, image_path FROM products WHERE ' . $where
    . ' ORDER BY featured DESC, created_at DESC LIMIT ' . $productsPerPage . ' OFFSET ' . $offset
);
$statement->execute($params);
$products = $statement->fetchAll();
$filterUrl = static function (string $categoryFilter, string $materialFilter): string {
    $query = array_filter(
        ['categoria' => $categoryFilter, 'material' => $materialFilter],
        static fn (string $value): bool => $value !== ''
    );

    return 'catalogo.php' . ($query ? '?' . http_build_query($query) : '');
};
$paginationUrl = static function (int $pageNumber) use ($category, $material): string {
    $query = array_filter(
        ['categoria' => $category, 'material' => $material, 'page' => $pageNumber > 1 ? (string) $pageNumber : ''],
        static fn (string $value): bool => $value !== ''
    );

    return 'catalogo.php' . ($query ? '?' . http_build_query($query) : '');
};
$resultStart = $totalProducts > 0 ? $offset + 1 : 0;
$resultEnd = min($offset + count($products), $totalProducts);

$pageTitle = 'Catálogo | Alma Joias';
$pageDescription = 'Explore alianças e joias artesanais em ouro 18k e prata. Veja os modelos e converse com o ateliê sobre um orçamento.';
$ogImage = 'assets/images/joia-07-aliancas.jpg';
require __DIR__ . '/includes/header.php';
?>
<section class="catalog-intro">
    <span class="eyebrow">PEÇAS COM HISTÓRIA</span>
    <h1>O próximo capítulo<br>começa <em>com você.</em></h1>
    <p>Conheça criações feitas à mão e encontre a inspiração para a sua próxima joia.</p>
</section>
<section class="section catalog-section">
    <nav class="chips" aria-label="Filtrar por categoria">
        <a class="chip <?= $category === '' ? 'is-active' : '' ?>" href="<?= e($filterUrl('', $material)) ?>" <?= $category === '' ? 'aria-current="page"' : '' ?>>Todas as peças</a>
        <?php foreach (categories() as $key => $label): ?>
            <a class="chip <?= $category === $key ? 'is-active' : '' ?>" href="<?= e($filterUrl($key, $material)) ?>" <?= $category === $key ? 'aria-current="page"' : '' ?>><?= e($label) ?></a>
        <?php endforeach; ?>
    </nav>
    <nav class="chips" aria-label="Filtrar por material">
        <a class="chip <?= $material === '' ? 'is-active' : '' ?>" href="<?= e($filterUrl($category, '')) ?>" <?= $material === '' ? 'aria-current="page"' : '' ?>>Todos os materiais</a>
        <?php foreach (materials() as $key => $label): ?>
            <a class="chip <?= $material === $key ? 'is-active' : '' ?>" href="<?= e($filterUrl($category, $key)) ?>" <?= $material === $key ? 'aria-current="page"' : '' ?>><?= e($label) ?></a>
        <?php endforeach; ?>
    </nav>
    <p class="catalog-result-count" aria-live="polite">Mostrando <?= $resultStart ?>–<?= $resultEnd ?> de <?= $totalProducts ?> <?= $totalProducts === 1 ? 'peça' : 'peças' ?></p>

    <?php if ($products): ?>
        <div class="product-grid catalog-grid">
            <?php foreach ($products as $product): ?>
                <article class="product-card">
                    <a class="product-image" href="produto.php?slug=<?= urlencode($product['slug']) ?>">
                        <img src="<?= e(product_image($product['image_path'])) ?>" alt="<?= e($product['title']) ?>" loading="lazy">
                        <span class="image-arrow" aria-hidden="true">↗</span>
                    </a>
                    <div class="product-meta"><span><?= e(categories()[$product['category']] ?? $product['category']) ?></span><span><?= e($product['material']) ?></span></div>
                    <h2><a href="produto.php?slug=<?= urlencode($product['slug']) ?>"><?= e($product['title']) ?></a></h2>
                    <div class="product-bottom"><span><?= e(money($product['price_from'])) ?></span><a class="product-detail-link" href="produto.php?slug=<?= urlencode($product['slug']) ?>">Detalhes <span aria-hidden="true">→</span></a></div>
                </article>
            <?php endforeach; ?>
        </div>
        <?php if ($totalPages > 1): ?>
            <nav class="pagination" aria-label="Paginação do catálogo">
                <?php if ($page > 1): ?><a href="<?= e($paginationUrl($page - 1)) ?>" rel="prev" aria-label="Página anterior">← Anterior</a><?php endif; ?>
                <span>Página <?= $page ?> de <?= $totalPages ?></span>
                <?php if ($page < $totalPages): ?><a href="<?= e($paginationUrl($page + 1)) ?>" rel="next" aria-label="Próxima página">Próxima →</a><?php endif; ?>
            </nav>
        <?php endif; ?>
    <?php else: ?>
        <div class="empty-state"><span>◈</span><h2>Nenhuma peça por aqui.</h2><p>Tente ajustar os filtros ou fale com a gente sobre uma criação sob medida.</p><a class="text-link" href="catalogo.php">Ver todas as peças <span aria-hidden="true">↗</span></a></div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
