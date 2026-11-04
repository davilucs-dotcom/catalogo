<?php
require_once __DIR__ . '/includes/bootstrap.php';

$category = $_GET['categoria'] ?? '';
$material = $_GET['material'] ?? '';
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

$statement = database()->prepare('SELECT id, title, slug, category, material, price_from, image_path FROM products WHERE ' . implode(' AND ', $filters) . ' ORDER BY featured DESC, created_at DESC');
$statement->execute($params);
$products = $statement->fetchAll();

$pageTitle = 'Catálogo | Alma Joias';
require __DIR__ . '/includes/header.php';
?>
<section class="catalog-intro">
    <span class="eyebrow">PEÇAS COM HISTÓRIA</span>
    <h1>O próximo capítulo<br>começa <em>com você.</em></h1>
    <p>Conheça criações feitas à mão e encontre a inspiração para a sua próxima joia.</p>
</section>
<section class="section catalog-section">
    <form class="filters" method="get" action="catalogo.php">
        <label>Categoria
            <select name="categoria">
                <option value="">Todas as peças</option>
                <?php foreach (categories() as $key => $label): ?>
                    <option value="<?= e($key) ?>" <?= $category === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Material
            <select name="material">
                <option value="">Todos os materiais</option>
                <?php foreach (materials() as $key => $label): ?>
                    <option value="<?= e($key) ?>" <?= $material === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <button class="button button-dark filter-button" type="submit">Filtrar peças</button>
        <?php if ($category || $material): ?><a class="clear-filters" href="catalogo.php">Limpar filtros</a><?php endif; ?>
    </form>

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
    <?php else: ?>
        <div class="empty-state"><span>◈</span><h2>Nenhuma peça por aqui.</h2><p>Tente ajustar os filtros ou fale com a gente sobre uma criação sob medida.</p><a class="text-link" href="catalogo.php">Ver todas as peças <span aria-hidden="true">↗</span></a></div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
