document.addEventListener('DOMContentLoaded', () => {
    const menuButton = document.querySelector('.menu-toggle');
    const navigation = document.querySelector('#site-nav');
    const closeMenu = () => {
        if (!menuButton || !navigation) {
            return;
        }

        menuButton.setAttribute('aria-expanded', 'false');
        menuButton.setAttribute('aria-label', 'Abrir menu');
        navigation.classList.remove('is-open');
    };

    if (menuButton && navigation) {
        menuButton.addEventListener('click', () => {
            const isOpen = menuButton.getAttribute('aria-expanded') === 'true';
            menuButton.setAttribute('aria-expanded', String(!isOpen));
            menuButton.setAttribute('aria-label', isOpen ? 'Abrir menu' : 'Fechar menu');
            navigation.classList.toggle('is-open', !isOpen);
        });

        navigation.querySelectorAll('a').forEach((link) => link.addEventListener('click', closeMenu));
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeMenu();
            }
        });
        document.addEventListener('click', (event) => {
            if (!navigation.contains(event.target) && !menuButton.contains(event.target)) {
                closeMenu();
            }
        });
    }

    const header = document.querySelector('.site-header');
    if (header) {
        const updateHeader = () => header.classList.toggle('is-scrolled', window.scrollY > 8);
        updateHeader();
        window.addEventListener('scroll', updateHeader, { passive: true });
    }

    const hero = document.querySelector('[data-hero-carousel]');
    if (hero) {
        const slides = Array.from(hero.querySelectorAll('.hero-slide'));
        const dots = Array.from(hero.querySelectorAll('[data-hero-slide]'));
        const currentLabel = hero.querySelector('[data-hero-current]');
        let currentSlide = Math.max(0, slides.findIndex((slide) => slide.classList.contains('is-active')));
        const showSlide = (index) => {
            if (!slides.length) {
                return;
            }

            currentSlide = (index + slides.length) % slides.length;
            slides.forEach((slide, slideIndex) => {
                const isActive = slideIndex === currentSlide;
                slide.classList.toggle('is-active', isActive);
                slide.setAttribute('aria-hidden', String(!isActive));
            });
            dots.forEach((dot, dotIndex) => {
                const isActive = dotIndex === currentSlide;
                dot.classList.toggle('is-active', isActive);
                dot.setAttribute('aria-pressed', String(isActive));
            });
            if (currentLabel) {
                currentLabel.textContent = String(currentSlide + 1).padStart(2, '0');
            }
        };

        const previousButton = hero.querySelector('[data-hero-previous]');
        const nextButton = hero.querySelector('[data-hero-next]');
        if (previousButton) {
            previousButton.addEventListener('click', () => showSlide(currentSlide - 1));
        }
        if (nextButton) {
            nextButton.addEventListener('click', () => showSlide(currentSlide + 1));
        }
        dots.forEach((dot) => {
            dot.addEventListener('click', () => showSlide(Number(dot.dataset.heroSlide)));
        });
    }

    const sizeSelect = document.querySelector('#ring-size');
    const quoteLink = document.querySelector('#whatsapp-quote');
    if (quoteLink) {
        const { product: title, material, price, phone } = quoteLink.dataset;
        const updateQuote = () => {
            const size = sizeSelect && sizeSelect.value ? ` Aro ${sizeSelect.value}.` : '';
            const message = `Olá! Tenho interesse na peça ${title}${material ? ` (${material})` : ''}.${size} Preço estimado: ${price || 'Sob consulta'}. Gostaria de um orçamento.\n${window.location.href.split('#')[0]}`;
            quoteLink.href = `https://wa.me/${phone}?text=${encodeURIComponent(message)}`;
        };

        if (sizeSelect) {
            sizeSelect.addEventListener('change', updateQuote);
        }
        updateQuote();
    }

    const mainImage = document.querySelector('#main-product-image');
    if (mainImage) {
        const thumbs = Array.from(document.querySelectorAll('.gallery-thumb'));
        let current = Math.max(0, thumbs.findIndex((thumb) => thumb.classList.contains('is-selected')));
        const showImage = (index) => {
            if (!thumbs.length) {
                return;
            }

            current = (index + thumbs.length) % thumbs.length;
            const thumb = thumbs[current];
            mainImage.classList.add('is-changing');
            mainImage.addEventListener('load', () => mainImage.classList.remove('is-changing'), { once: true });
            mainImage.addEventListener('error', () => mainImage.classList.remove('is-changing'), { once: true });
            mainImage.src = thumb.dataset.image;
            if (mainImage.complete) {
                mainImage.classList.remove('is-changing');
            }
            thumbs.forEach((item) => {
                item.classList.remove('is-selected');
                item.setAttribute('aria-pressed', 'false');
            });
            thumb.classList.add('is-selected');
            thumb.setAttribute('aria-pressed', 'true');
        };
        thumbs.forEach((thumb, index) => {
            thumb.addEventListener('click', () => showImage(index));
        });

        const frame = mainImage.closest('.detail-main-image') || mainImage.parentElement;
        let startX = null;
        let lastSwipeAt = 0;
        frame.addEventListener('touchstart', (event) => {
            startX = event.touches[0].clientX;
        }, { passive: true });
        frame.addEventListener('touchend', (event) => {
            if (startX === null) {
                return;
            }

            const distance = event.changedTouches[0].clientX - startX;
            if (Math.abs(distance) > 45 && thumbs.length > 1) {
                lastSwipeAt = Date.now();
                showImage(current + (distance < 0 ? 1 : -1));
            }
            startX = null;
        }, { passive: true });

        if (typeof HTMLDialogElement === 'function') {
            const dialog = document.createElement('dialog');
            dialog.className = 'lightbox';
            dialog.setAttribute('aria-label', 'Imagem ampliada');
            dialog.innerHTML = '<img alt=""><button type="button" class="lightbox-close" aria-label="Fechar imagem">×</button>';
            document.body.appendChild(dialog);

            const enlargedImage = dialog.querySelector('img');
            frame.insertAdjacentHTML('beforeend', '<span class="zoom-hint">Toque para ampliar</span>');
            frame.addEventListener('click', (event) => {
                if (Date.now() - lastSwipeAt < 500) {
                    event.preventDefault();
                    return;
                }

                enlargedImage.src = mainImage.src;
                enlargedImage.alt = mainImage.alt || frame.getAttribute('aria-label') || '';
                dialog.showModal();
            });
            dialog.querySelector('.lightbox-close').addEventListener('click', () => dialog.close());
            dialog.addEventListener('click', (event) => {
                if (event.target === dialog) {
                    dialog.close();
                }
            });
            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && dialog.open) {
                    event.preventDefault();
                    dialog.close();
                }
            });
        }
    }
});
