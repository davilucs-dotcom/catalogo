</main>
<footer class="site-footer">
    <a class="brand footer-brand" href="index.php">
        <span class="brand-mark" aria-hidden="true">A</span>
        <span>alma<span class="brand-light"> joias</span><small>FEITAS PARA A SUA HISTÓRIA</small></span>
    </a>
    <p>Feito à mão, com tempo, cuidado e transparência.</p>
    <a href="catalogo.php">Explore o catálogo <span aria-hidden="true">↗</span></a>
    <small>© <?= date('Y') ?> Alma Joias. Cada peça, uma história.</small>
</footer>
<?php if (($bodyClass ?? '') !== 'product-page'): ?>
    <?php require __DIR__ . '/whatsapp-float.php'; ?>
<?php endif; ?>
<script src="assets/js/app.js?v=<?= (int) filemtime(__DIR__ . '/../assets/js/app.js') ?>" defer></script>
</body>
</html>
