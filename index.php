<?php
require_once __DIR__ . '/includes/bootstrap.php';

$featuredProducts = database()->query(
    'SELECT id, title, slug, material, price_from, image_path FROM products WHERE is_active = 1 AND featured = 1 ORDER BY created_at DESC LIMIT 3'
)->fetchAll();

$pageTitle = 'Alma Joias | Feitas para a sua história';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="hero-image" role="img" aria-label="Aliança de ouro artesanal em destaque"></div>
    <div class="hero-content">
        <span class="eyebrow"><span class="eyebrow-line"></span> JOIAS COM SIGNIFICADO</span>
        <h1>O ouro muda.<br><em>A história permanece.</em></h1>
        <p>Peças feitas à mão, sob medida para acompanhar o que realmente importa — inclusive com o ouro que já é seu.</p>
        <a class="button button-dark" href="catalogo.php">Encontre a sua peça <span aria-hidden="true">↗</span></a>
        <div class="hero-note"><span class="note-sparkle">✳</span> Do primeiro desenho ao último polimento,<br>cada detalhe tem intenção.</div>
    </div>
    <div class="hero-index"><span>01</span> / 03</div>
</section>

<section class="trust-strip" aria-label="Diferenciais">
    <div><span class="trust-icon">✳</span><span>Feito à mão<br><small>no nosso ateliê</small></span></div>
    <div><span class="trust-icon">◈</span><span>Ouro com origem<br><small>e transparência</small></span></div>
    <div><span class="trust-icon">♡</span><span>Feito para você<br><small>e para durar</small></span></div>
</section>

<section class="section value-section" id="nosso-processo">
    <div class="value-image-wrap">
        <img src="assets/images/joia-02-anel-coracao.jpeg" alt="Anel dourado com desenho de coração em caixa de presente" loading="lazy">
        <span class="image-caption">A beleza também está no processo.</span>
    </div>
    <div class="value-copy">
        <span class="eyebrow">UMA NOVA VIDA PARA O SEU OURO</span>
        <h2>O que já é seu<br>pode <em>brilhar de novo.</em></h2>
        <p>Uma joia antiga guarda memórias. Nós transformamos esse ouro em uma peça nova, feita para o seu momento de agora — sem apagar a história que veio antes.</p>
        <div class="transparency-card">
            <span class="transparency-icon">◉</span>
            <div><strong>Transparência, de verdade.</strong><p>A pesagem do seu ouro é registrada em vídeo. Você acompanha cada etapa, do antes ao depois.</p></div>
        </div>
        <a class="text-link" href="<?= e(whatsapp_url('Olá! Quero saber como reaproveitar meu ouro antigo.')) ?>" target="_blank" rel="noopener noreferrer">Converse sobre seu ouro <span aria-hidden="true">↗</span></a>
    </div>
</section>

<section class="section atelier-section">
    <div class="section-heading">
        <div>
            <span class="eyebrow">PEÇAS DO NOSSO ATELIÊ</span>
            <h2>Feitas com cuidado.<br><em>Feitas para durar.</em></h2>
        </div>
        <p>Algumas das joias criadas e escolhidas com carinho em nosso ateliê.</p>
    </div>
    <div class="atelier-gallery">
        <figure class="atelier-photo">
            <img src="assets/images/joia-01-pulseira-coracao.jpeg" alt="Pulseira dourada com pingente de coração dentro da caixa de presente" loading="lazy">
            <figcaption>Um presente com significado</figcaption>
        </figure>
        <figure class="atelier-photo">
            <img src="assets/images/joia-02-anel-coracao.jpeg" alt="Anel dourado com desenho de coração em caixa preta" loading="lazy">
            <figcaption>Detalhes feitos à mão</figcaption>
        </figure>
        <figure class="atelier-photo">
            <img src="assets/images/joia-03-anel-esmeralda.jpeg" alt="Anel dourado com pedra verde dentro de estojo preto" loading="lazy">
            <figcaption>Cor e personalidade</figcaption>
        </figure>
        <figure class="atelier-photo">
            <img src="assets/images/joia-04-anel-rubi.jpeg" alt="Anel dourado com pedra vermelha sobre tecido claro" loading="lazy">
            <figcaption>Uma peça que chama atenção</figcaption>
        </figure>
        <figure class="atelier-photo">
            <img src="assets/images/joia-05-pulseiras-elo.jpeg" alt="Pulseiras douradas de elos sobre uma luva escura" loading="lazy">
            <figcaption>Trabalho em cada elo</figcaption>
        </figure>
        <figure class="atelier-photo">
            <img src="assets/images/joia-06-aliancas.jpeg" alt="Par de alianças douradas em estojo claro" loading="lazy">
            <figcaption>Um novo capítulo a dois</figcaption>
        </figure>
        <figure class="atelier-photo">
            <img src="assets/images/joia-07-pulseira-no-pulso.jpeg" alt="Pulseira dourada sendo apresentada no pulso" loading="lazy">
            <figcaption>Beleza para acompanhar você</figcaption>
        </figure>
        <figure class="atelier-photo">
            <img src="assets/images/joia-08-pulseiras-na-mao.jpeg" alt="Pulseiras douradas de elos apresentadas na mão" loading="lazy">
            <figcaption>Textura e brilho de perto</figcaption>
        </figure>
        <figure class="atelier-photo">
            <img src="assets/images/joia-09-pulseiras-na-mao-detalhe.jpeg" alt="Detalhe de pulseiras douradas de elos sobre uma luva escura" loading="lazy">
            <figcaption>Prontas para uma nova história</figcaption>
        </figure>
    </div>
    <a class="button button-dark atelier-contact" href="<?= e(whatsapp_url('Olá! Vi as peças do ateliê e gostaria de saber mais sobre uma joia.')) ?>" target="_blank" rel="noopener noreferrer">Gostou de alguma? Fale com a gente <span aria-hidden="true">↗</span></a>
</section>

<section class="section collection-section">
    <div class="section-heading">
        <div><span class="eyebrow">FEITAS COM INTENÇÃO</span><h2>Escolhas que contam<br><em>a sua história.</em></h2></div>
        <a class="text-link" href="catalogo.php">Ver todas as peças <span aria-hidden="true">↗</span></a>
    </div>
    <?php if ($featuredProducts): ?>
        <div class="product-grid">
            <?php foreach ($featuredProducts as $product): ?>
                <article class="product-card">
                    <a class="product-image" href="produto.php?slug=<?= urlencode($product['slug']) ?>">
                        <img src="<?= e(product_image($product['image_path'])) ?>" alt="<?= e($product['title']) ?>" loading="lazy">
                        <span class="image-arrow" aria-hidden="true">↗</span>
                    </a>
                    <div class="product-meta"><span><?= e($product['material']) ?></span><span><?= e(money($product['price_from'])) ?></span></div>
                    <h3><a href="produto.php?slug=<?= urlencode($product['slug']) ?>"><?= e($product['title']) ?></a></h3>
                    <a class="product-detail-link" href="produto.php?slug=<?= urlencode($product['slug']) ?>">Conheça a peça <span aria-hidden="true">→</span></a>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="empty-note">Estamos preparando novidades. <a href="catalogo.php">Explore o catálogo completo.</a></p>
    <?php endif; ?>
</section>

<section class="closing-banner">
    <span class="eyebrow">A SUA HISTÓRIA MERECE UMA JOIA À ALTURA</span>
    <h2>Vamos desenhar algo<br><em>que seja só seu?</em></h2>
    <a class="button button-light" href="<?= e(whatsapp_url('Olá! Quero conversar sobre uma joia feita sob encomenda.')) ?>" target="_blank" rel="noopener noreferrer">Conte sua ideia <span aria-hidden="true">↗</span></a>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
