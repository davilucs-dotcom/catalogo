<?php
require_once __DIR__ . '/includes/bootstrap.php';

$featuredProducts = database()->query(
    'SELECT id, title, slug, material, price_from, image_path FROM products WHERE is_active = 1 AND featured = 1 ORDER BY created_at DESC LIMIT 4'
)->fetchAll();

$categories = [
    ['title' => 'Alianças de casamento', 'image' => 'joia-07-aliancas', 'alt' => 'Par de alianças douradas em estojo claro', 'slug' => 'alianca-casamento'],
    ['title' => 'Alianças de noivado', 'image' => 'joia-07-aliancas', 'alt' => 'Alianças douradas para noivado em estojo claro', 'slug' => 'alianca-noivado'],
    ['title' => 'Anéis', 'image' => 'joia-03-anel-esmeralda-formatura', 'alt' => 'Anel dourado com pedra verde', 'slug' => 'aneis'],
    ['title' => 'Outras joias', 'image' => 'joia-06-pulseiras-elo', 'alt' => 'Pulseiras douradas de elos', 'slug' => 'outras-joias'],
];

$heroSlides = [
    ['image' => 'joia-07-aliancas', 'alt' => 'Par de alianças douradas em estojo claro'],
    ['image' => 'joia-03-anel-esmeralda-formatura', 'alt' => 'Anel dourado com pedra verde em estojo'],
    ['image' => 'joia-02-anel-coracao', 'alt' => 'Anel dourado com detalhe de coração'],
];

$atelier = [
    ['joia-02-anel-coracao', 'Anel dourado com desenho de coração em caixa preta', 'Detalhes feitos à mão', 'is-large'],
    ['joia-03-anel-esmeralda-formatura', 'Anel dourado com pedra verde em estojo de formatura', 'Cor e personalidade', ''],
    ['joia-05-anel-rubi', 'Anel dourado vazado com pedra vermelha em formato navete', 'Uma peça que chama atenção', ''],
    ['joia-04-anel-esmeralda-quadrado', 'Anel dourado com pedra verde quadrada em estojo', 'Brilho em cada ângulo', ''],
    ['joia-08-pulseira-no-pulso', 'Pulseira dourada de elos apresentada no pulso', 'Para usar todos os dias', ''],
];

$faq = [
    ['Posso usar meu ouro antigo?', 'Podemos avaliar o seu ouro para reaproveitamento na fabricação de uma nova peça. A pesagem é registrada em vídeo, e explicamos as possibilidades e o orçamento antes de você decidir.'],
    ['Quanto tempo leva para ficar pronta?', 'O prazo depende do modelo e dos detalhes escolhidos. Confirmamos o prazo junto com o orçamento, antes de iniciar a produção.'],
    ['Como descubro o tamanho do meu aro?', 'Se não souber seu aro, converse com a gente pelo WhatsApp antes de pedir o orçamento. Podemos orientar você sobre como confirmar a medida.'],
    ['Os preços do site são finais?', 'Não. Os valores são estimativas “a partir de”. O orçamento é confirmado pelo atendimento de acordo com os detalhes da peça.'],
    ['Quais materiais vocês trabalham?', 'O catálogo apresenta peças em ouro 18k e prata. A disponibilidade de material, acabamento e pedras pode ser confirmada no atendimento.'],
];

$pageTitle = 'Alma Joias | Alianças e joias feitas à mão sob encomenda';
$pageDescription = 'Alianças e joias em ouro 18k e prata feitas à mão. Converse sobre reaproveitar seu ouro antigo e peça um orçamento pelo WhatsApp.';
$ogImage = 'assets/images/joia-07-aliancas.jpg';
require __DIR__ . '/includes/header.php';
?>
<section class="hero" aria-label="Destaques Alma Joias" data-hero-carousel>
    <div class="hero-slides">
        <?php foreach ($heroSlides as $index => $slide): ?>
            <div class="hero-slide <?= $index === 0 ? 'is-active' : '' ?>" aria-hidden="<?= $index === 0 ? 'false' : 'true' ?>">
                <?= picture($slide['image'], $slide['alt'], [
                    'class' => 'hero-slide-image',
                    'loading' => $index === 0 ? 'eager' : 'lazy',
                    'priority' => $index === 0,
                    'width' => 1200,
                    'height' => 900,
                    'sizes' => '100vw',
                ]) ?>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="hero-content">
        <span class="eyebrow"><span class="eyebrow-line"></span> ALMA JOIAS · FEITAS PARA A SUA HISTÓRIA</span>
        <h1>Uma joia para<br><em>o que importa.</em></h1>
        <p>Alianças e criações feitas à mão, sob encomenda e com espaço para a sua história — inclusive a do ouro que já é seu.</p>
        <ul class="hero-chips" aria-label="Diferenciais">
            <li>Ouro 18k e prata</li>
            <li>Feito à mão</li>
            <li>Sob encomenda</li>
        </ul>
        <div class="hero-actions">
            <a class="button button-dark" href="catalogo.php">Ver catálogo <span aria-hidden="true">↗</span></a>
            <a class="button button-outline hero-whatsapp" href="<?= e(whatsapp_url('Olá! Quero fazer um orçamento de uma joia sob encomenda.')) ?>" target="_blank" rel="noopener noreferrer">Fale com a gente</a>
        </div>
        <div class="hero-controls">
            <button type="button" class="hero-arrow" data-hero-previous aria-label="Destaque anterior">←</button>
            <div class="hero-pagination" aria-label="Escolher destaque">
                <?php foreach ($heroSlides as $index => $slide): ?>
                    <button type="button" class="hero-dot <?= $index === 0 ? 'is-active' : '' ?>" data-hero-slide="<?= $index ?>" aria-label="Mostrar destaque <?= $index + 1 ?>: <?= e($slide['alt']) ?>" aria-pressed="<?= $index === 0 ? 'true' : 'false' ?>"></button>
                <?php endforeach; ?>
            </div>
            <button type="button" class="hero-arrow" data-hero-next aria-label="Próximo destaque">→</button>
            <span class="hero-counter" aria-live="polite"><span data-hero-current>01</span> / <?= count($heroSlides) < 10 ? '0' : '' ?><?= count($heroSlides) ?></span>
        </div>
    </div>
</section>

<section class="trust-strip" aria-label="Diferenciais">
    <div><span class="trust-icon" aria-hidden="true">✳</span><span>Feito à mão<br><small>no nosso ateliê</small></span></div>
    <div><span class="trust-icon" aria-hidden="true">◈</span><span>Ouro 18k e prata<br><small>seu ouro pesado em vídeo</small></span></div>
    <div><span class="trust-icon" aria-hidden="true">♡</span><span>Sob medida<br><small>para você e para durar</small></span></div>
</section>

<section class="section category-section" aria-labelledby="category-title">
    <div class="section-heading">
        <div><span class="eyebrow">ENCONTRE A SUA</span><h2 id="category-title">Escolha por <em>estilo.</em></h2></div>
        <a class="text-link" href="catalogo.php">Ver todas as joias <span aria-hidden="true">↗</span></a>
    </div>
    <div class="category-grid">
        <?php foreach ($categories as $category): ?>
            <a class="category-card" href="catalogo.php?categoria=<?= urlencode($category['slug']) ?>">
                <?= picture($category['image'], $category['alt'], ['sizes' => '(max-width: 650px) 80vw, 33vw']) ?>
                <span class="category-card-label"><strong><?= e($category['title']) ?></strong><span aria-hidden="true">↗</span></span>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section class="section collection-section featured-section">
    <div class="section-heading">
        <div><span class="eyebrow">ESCOLHAS DO ATELIÊ</span><h2>Peças para <em>marcar momentos.</em></h2></div>
        <a class="text-link" href="catalogo.php">Explorar o catálogo <span aria-hidden="true">↗</span></a>
    </div>
    <?php if ($featuredProducts): ?>
        <div class="product-grid">
            <?php foreach ($featuredProducts as $product): ?>
                <article class="product-card">
                    <a class="product-image" href="produto.php?slug=<?= urlencode($product['slug']) ?>" aria-label="Ver <?= e($product['title']) ?>">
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

<section class="section value-section">
    <div class="value-image-wrap">
        <?= picture('joia-06-pulseiras-elo', 'Pulseiras douradas de elos apresentadas sobre uma luva preta', [
            'width' => 590,
            'height' => 1042,
            'sizes' => '(max-width: 900px) 100vw, 50vw',
        ]) ?>
        <span class="image-caption">A beleza também está no processo.</span>
    </div>
    <div class="value-copy">
        <span class="eyebrow">UMA NOVA VIDA PARA O SEU OURO</span>
        <h2>O que já é seu<br>pode <em>brilhar de novo.</em></h2>
        <p>Uma joia antiga guarda memórias. Converse com a gente sobre transformar seu ouro em uma peça nova, feita para o seu momento de agora.</p>
        <div class="transparency-card">
            <span class="transparency-icon" aria-hidden="true">◉</span>
            <div><strong>Transparência, de verdade.</strong><p>A pesagem do seu ouro é registrada em vídeo. Você acompanha o peso antes e depois do processo.</p></div>
        </div>
        <a class="text-link" href="<?= e(whatsapp_url('Olá! Quero saber se meu ouro antigo pode ser reaproveitado em uma nova joia.')) ?>" target="_blank" rel="noopener noreferrer">Converse sobre seu ouro <span aria-hidden="true">↗</span></a>
    </div>
</section>

<section class="section process-section" id="nosso-processo" aria-labelledby="como-funciona">
    <div class="section-heading">
        <div><span class="eyebrow">COMO FUNCIONA</span><h2 id="como-funciona">Da conversa à joia<br><em>em quatro passos.</em></h2></div>
    </div>
    <ol class="steps">
        <li><h3>Conte sua ideia</h3><p>Escolha uma peça do catálogo ou explique pelo WhatsApp o que gostaria de criar.</p></li>
        <li><h3>Converse sobre o ouro</h3><p>Se quiser reaproveitar ouro antigo, avaliamos a peça e registramos a pesagem em vídeo.</p></li>
        <li><h3>Receba seu orçamento</h3><p>Apresentamos os detalhes e o valor estimado para você avaliar antes de confirmar.</p></li>
        <li><h3>Feita sob encomenda</h3><p>Com o pedido alinhado, sua joia é produzida artesanalmente. O prazo é informado no orçamento.</p></li>
    </ol>
</section>

<section class="section atelier-section">
    <div class="section-heading">
        <div><span class="eyebrow">PEÇAS DO NOSSO ATELIÊ</span><h2>Feitas com cuidado.<br><em>Feitas para durar.</em></h2></div>
        <p>Algumas das joias criadas em nosso ateliê.</p>
    </div>
    <div class="atelier-gallery is-mosaic">
        <?php foreach ($atelier as [$file, $alt, $caption, $class]): ?>
            <figure class="atelier-photo <?= e($class) ?>">
                <?= picture($file, $alt, ['sizes' => $class ? '(max-width: 650px) 100vw, 50vw' : '(max-width: 650px) 50vw, 25vw']) ?>
                <figcaption><?= e($caption) ?></figcaption>
            </figure>
        <?php endforeach; ?>
    </div>
    <a class="button button-dark atelier-contact" href="<?= e(whatsapp_url('Olá! Vi as peças do ateliê e gostaria de saber mais sobre uma joia.')) ?>" target="_blank" rel="noopener noreferrer">Gostou de alguma? Fale com a gente <span aria-hidden="true">↗</span></a>
</section>

<section class="section faq-section" aria-labelledby="faq-titulo">
    <div class="section-heading"><div><span class="eyebrow">DÚVIDAS FREQUENTES</span><h2 id="faq-titulo">Antes de pedir,<br><em>vale saber.</em></h2></div></div>
    <div class="faq-list">
        <?php foreach ($faq as [$question, $answer]): ?>
            <details><summary><?= e($question) ?></summary><p><?= e($answer) ?></p></details>
        <?php endforeach; ?>
    </div>
</section>

<section class="closing-banner">
    <span class="eyebrow">A SUA HISTÓRIA MERECE UMA JOIA À ALTURA</span>
    <h2>Vamos desenhar algo<br><em>que seja só seu?</em></h2>
    <a class="button button-light" href="<?= e(whatsapp_url('Olá! Quero conversar sobre uma joia feita sob encomenda.')) ?>" target="_blank" rel="noopener noreferrer">Conte sua ideia <span aria-hidden="true">↗</span></a>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
