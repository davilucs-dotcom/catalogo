document.addEventListener('DOMContentLoaded', () => {
    const menuButton = document.querySelector('.menu-toggle');
    const navigation = document.querySelector('#site-nav');

    if (menuButton && navigation) {
        menuButton.addEventListener('click', () => {
            const isOpen = menuButton.getAttribute('aria-expanded') === 'true';
            menuButton.setAttribute('aria-expanded', String(!isOpen));
            navigation.classList.toggle('is-open', !isOpen);
        });

        navigation.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                menuButton.setAttribute('aria-expanded', 'false');
                navigation.classList.remove('is-open');
            });
        });
    }

    const sizeSelect = document.querySelector('#ring-size');
    const quoteLink = document.querySelector('#whatsapp-quote');
    if (sizeSelect && quoteLink) {
        const title = quoteLink.dataset.product;
        const material = quoteLink.dataset.material;
        const phone = quoteLink.dataset.phone;

        const updateQuote = () => {
            const size = sizeSelect.value ? ` Aro ${sizeSelect.value}.` : '';
            const message = `Olá! Tenho interesse na ${title} (${material}).${size} Gostaria de um orçamento.`;
            quoteLink.href = `https://wa.me/${phone}?text=${encodeURIComponent(message)}`;
        };

        sizeSelect.addEventListener('change', updateQuote);
        updateQuote();
    }

    const mainImage = document.querySelector('#main-product-image');
    if (mainImage) {
        document.querySelectorAll('.gallery-thumb').forEach((button) => {
            button.addEventListener('click', () => {
                mainImage.src = button.dataset.image;
                document.querySelectorAll('.gallery-thumb').forEach((thumb) => thumb.classList.remove('is-selected'));
                button.classList.add('is-selected');
            });
        });
    }
});
