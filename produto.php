<?php
require_once __DIR__ . '/includes/bootstrap.php';

$slug = $_GET['slug'] ?? '';
$statement = database()->prepare('SELECT * FROM products WHERE slug = :slug AND is_active = 1 LIMIT 1');
$statement->execute(['slug' => $slug]);
$product = $statement->fetch();
if (!$product) {
    http_response_code(404);
    $pageTitle = 'Peça não encontrada | Alma Joias';
    require __DIR__ . '/includes/header.php';
    echo '<section class="empty-state not-found"><span>◈</span><h1>Essa peça não foi encontrada.</h1><p>Ela pode ter ganhado uma nova história. Explore o catálogo para encontrar outras criações.</p><a class="button button-dark" href="catalogo.php">Voltar ao catálogo</a></section>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$gallery = json_decode($product['gallery'] ?: '[]', true);
$images = array_values(array_filter(array_merge([$product['image_path']], is_array($gallery) ? $gallery : [])));
$message = 'Olá! Tenho interesse na ' . $product['title'] . ' (' . $product['material'] . '). Gostaria de um orçamento.';
$pageTitle = $product['title'] . ' | Alma Joias';
$pageDescription = 'Conheça a peça ' . $product['title'] . ', em ' . $product['material'] . ', feita sob encomenda. Consulte os detalhes e peça um orçamento pelo WhatsApp.';
$ogImage = product_image($images[0] ?? null);
$bodyClass = 'product-page';
$requiresRingSize = in_array($product['category'], ['alianca-casamento', 'alianca-noivado', 'aneis'], true);
require __DIR__ . '/includes/header.php';
?>
<nav class="breadcrumbs" aria-label="Navegação estrutural"><a href="index.php">Início</a><span>/</span><a href="catalogo.php">Catálogo</a><span>/</span><span><?= e($product['title']) ?></span></nav>
<section class="product-detail">
    <div class="detail-gallery">
        <button class="detail-main-image" type="button" aria-label="Ampliar foto de <?= e($product['title']) ?>">
            <img id="main-product-image" src="<?= e(product_image($images[0] ?? null)) ?>" alt="">
        </button>
        <?php if (count($images) > 1): ?>
            <div class="gallery-thumbnails">
                <?php foreach ($images as $index => $image): ?>
                    <button class="gallery-thumb <?= $index === 0 ? 'is-selected' : '' ?>" type="button" data-image="<?= e($image) ?>" aria-label="Ver foto <?= $index + 1 ?>" aria-pressed="<?= $index === 0 ? 'true' : 'false' ?>">
                        <img src="<?= e(product_image($image)) ?>" alt="" loading="lazy">
                    </button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    <div class="detail-copy">
        <span class="eyebrow"><?= e(categories()[$product['category']] ?? $product['category']) ?> · <?= e($product['material']) ?></span>
        <h1><?= e($product['title']) ?></h1>
        <p class="detail-price"><?= e(money($product['price_from'])) ?></p>
        <p class="price-disclaimer">Valor estimado. O orçamento final é confirmado pelo atendimento.</p>
        <p class="detail-description"><?= nl2br(e($product['description'])) ?></p>
        <div class="technical-details">
            <div><span>Material</span><strong><?= e($product['material']) ?></strong></div>
            <div><span>Gramatura média</span><strong><?= $product['average_weight'] !== null ? e(number_format((float) $product['average_weight'], 2, ',', '.') . ' g') : 'Sob consulta' ?></strong></div>
            <div><span>Pedra</span><strong><?= e($product['stone'] ?: 'Sem pedra') ?></strong></div>
            <div><span>Produção</span><strong>Feita sob encomenda</strong></div>
        </div>
        <?php if ($requiresRingSize): ?>
            <label class="size-select">Aro
                <select id="ring-size">
                    <option value="">Escolha seu aro</option>
                    <?php for ($size = 10; $size <= 35; $size++): ?><option value="<?= $size ?>"><?= $size ?></option><?php endfor; ?>
                </select>
            </label>
        <?php endif; ?>
        <a class="button button-dark whatsapp-cta" id="whatsapp-quote" data-product="<?= e($product['title']) ?>" data-material="<?= e($product['material']) ?>" data-price="<?= e(money($product['price_from'])) ?>" data-phone="<?= e(whatsapp_number()) ?>" href="<?= e(whatsapp_url($message)) ?>" target="_blank" rel="noopener noreferrer">
            Fazer orçamento no WhatsApp <span aria-hidden="true">↗</span>
        </a>
        <p class="made-to-order">Dúvidas sobre o aro ou personalização? A gente te ajuda.</p>
    </div>
</section>
<section class="detail-reassurance"><span>✳</span><div><strong>Seu ouro pode fazer parte dessa história.</strong><p>Consulte nossa equipe sobre o reaproveitamento do seu ouro, com pesagem registrada em vídeo.</p></div><a class="text-link" href="<?= e(whatsapp_url('Olá! Quero saber como reaproveitar meu ouro antigo.')) ?>" target="_blank" rel="noopener noreferrer">Saiba mais ↗</a></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
