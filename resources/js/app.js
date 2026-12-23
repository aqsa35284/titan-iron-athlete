import './bootstrap';
import { initHeroScrollSequence } from './hero-scroll-sequence';
import { initFitnessCalculators } from './calculators';
import { initCartDrawerAndWishlist } from './cart-drawer';

document.addEventListener('DOMContentLoaded', () => {
    initHeroScrollSequence();
    initFitnessCalculators();
    initCartDrawerAndWishlist();

    // Smooth-scroll same-page hash anchors with sticky header offset (avoids CSS scroll-behavior conflict with GSAP ScrollTrigger)
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    document.querySelectorAll('a[href*="#"]').forEach((link) => {
        link.addEventListener('click', (event) => {
            if (event.defaultPrevented || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
                return;
            }
            const rawHref = link.getAttribute('href');
            if (!rawHref || rawHref === '#') {
                return;
            }
            let url;
            try {
                url = new URL(rawHref, window.location.href);
            } catch {
                return;
            }
            if (
                url.origin !== window.location.origin ||
                url.pathname !== window.location.pathname ||
                url.search !== window.location.search ||
                !url.hash
            ) {
                return;
            }
            let target = null;
            try {
                target = document.querySelector(url.hash);
            } catch {
                return;
            }
            if (!target) {
                return;
            }
            event.preventDefault();
            const headerHeight = document.querySelector('header')?.offsetHeight || 0;
            const top = Math.max(0, target.getBoundingClientRect().top + window.scrollY - headerHeight);
            window.scrollTo({
                top,
                behavior: prefersReducedMotion ? 'auto' : 'smooth',
            });
            history.replaceState(null, '', url.hash);
        });
    });

    // Header Account Dropdown
    const accountDropdown = document.querySelector('[data-account-dropdown]');
    if (accountDropdown) {
        const accountToggle = accountDropdown.querySelector('[data-account-toggle]');
        const accountMenu = accountDropdown.querySelector('[data-account-menu]');

        const closeAccountMenu = () => {
            if (accountMenu) accountMenu.classList.add('hidden');
            if (accountToggle) accountToggle.setAttribute('aria-expanded', 'false');
        };

        if (accountToggle && accountMenu) {
            accountToggle.addEventListener('click', (event) => {
                event.stopPropagation();
                const isOpen = !accountMenu.classList.contains('hidden');
                accountMenu.classList.toggle('hidden', isOpen);
                accountToggle.setAttribute('aria-expanded', String(!isOpen));
            });

            document.addEventListener('click', (event) => {
                if (!accountDropdown.contains(event.target)) {
                    closeAccountMenu();
                }
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    closeAccountMenu();
                }
            });
        }
    }

    // Checkout wallet / payment method switcher
    const paymentRadios = document.querySelectorAll('[data-payment-radio]');
    const walletPanel = document.querySelector('[data-wallet-panel]');
    const sandboxPanel = document.querySelector('[data-sandbox-panel]');
    if (paymentRadios.length > 0) {
        let walletsData = {};
        if (walletPanel) {
            try {
                walletsData = JSON.parse(walletPanel.getAttribute('data-wallets') || '{}');
            } catch {
                walletsData = {};
            }
        }

        const walletLabelEl = walletPanel?.querySelector('[data-wallet-label]');
        const walletTitleEl = walletPanel?.querySelector('[data-wallet-title]');
        const walletNumberEl = walletPanel?.querySelector('[data-wallet-number]');
        const walletInstructionsEl = walletPanel?.querySelector('[data-wallet-instructions]');
        const copyWalletBtn = walletPanel?.querySelector('[data-copy-wallet]');
        const senderInput = document.querySelector('#sender_phone');
        const tidInput = document.querySelector('#transaction_id');

        const syncPaymentUi = (method) => {
            const isWallet = ['jazzcash', 'easypaisa', 'nayapay'].includes(method);
            if (walletPanel) {
                walletPanel.classList.toggle('hidden', !isWallet);
                if (isWallet && walletsData[method]) {
                    const info = walletsData[method];
                    if (walletLabelEl) walletLabelEl.textContent = `${info.label} Transfer Details`;
                    if (walletTitleEl) walletTitleEl.textContent = info.account_title || '';
                    if (walletNumberEl) walletNumberEl.textContent = info.account_number || '';
                    if (walletInstructionsEl) walletInstructionsEl.textContent = info.instructions || '';
                }
            }
            if (sandboxPanel) {
                sandboxPanel.classList.toggle('hidden', method !== 'sandbox_card');
            }
            if (senderInput) senderInput.required = isWallet;
            if (tidInput) tidInput.required = isWallet;
        };

        paymentRadios.forEach((radio) => {
            radio.addEventListener('change', () => {
                if (radio.checked) {
                    syncPaymentUi(radio.value);
                }
            });
            if (radio.checked) {
                syncPaymentUi(radio.value);
            }
        });

        if (copyWalletBtn && walletNumberEl) {
            copyWalletBtn.addEventListener('click', async () => {
                const rawText = (walletNumberEl.textContent || '').trim();
                const primaryNumber = rawText.split('|')[0].trim();
                try {
                    await navigator.clipboard.writeText(primaryNumber);
                    const original = copyWalletBtn.textContent;
                    copyWalletBtn.textContent = 'Copied!';
                    setTimeout(() => {
                        copyWalletBtn.textContent = original;
                    }, 1800);
                } catch {
                    // Clipboard API unavailable
                }
            });
        }
    }

    // Mobile nav toggle
    const navToggle = document.querySelector('[data-mobile-nav-toggle]');
    const navMenu = document.querySelector('[data-mobile-nav-menu]');
    if (navToggle && navMenu) {
        navToggle.addEventListener('click', () => {
            const expanded = navToggle.getAttribute('aria-expanded') === 'true';
            navToggle.setAttribute('aria-expanded', String(!expanded));
            navMenu.classList.toggle('hidden');
        });

        navMenu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                navMenu.classList.add('hidden');
                navToggle.setAttribute('aria-expanded', 'false');
            });
        });
    }

    // Product gallery thumbnail switcher
    const mainImage = document.querySelector('[data-product-main-image]');
    const galleryButtons = document.querySelectorAll('[data-product-thumb]');
    if (mainImage && galleryButtons.length > 0) {
        galleryButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const src = btn.getAttribute('data-image-src');
                const alt = btn.getAttribute('data-image-alt') || '';
                if (src) {
                    mainImage.setAttribute('src', src);
                    mainImage.setAttribute('alt', alt);
                }
                galleryButtons.forEach((other) => other.classList.remove('border-gold', 'ring-1', 'ring-gold'));
                btn.classList.add('border-gold', 'ring-1', 'ring-gold');
            });
        });
    }

    // Product variant price, stock & WhatsApp quick-order updater
    const variantRadios = document.querySelectorAll('[data-variant-radio]');
    const priceDisplay = document.querySelector('[data-product-price-display]');
    const stockDisplay = document.querySelector('[data-product-stock-display]');
    const addToCartBtn = document.querySelector('[data-add-to-cart-btn]');
    const productWhatsappLink = document.querySelector('[data-product-whatsapp]');
    if (variantRadios.length > 0) {
        const syncVariantMeta = (radio) => {
            const priceText = radio.getAttribute('data-variant-price');
            const variantName = radio.getAttribute('data-variant-name') || '';
            const stockCount = Number(radio.getAttribute('data-variant-stock') || '0');
            if (priceDisplay && priceText) {
                priceDisplay.textContent = priceText;
            }
            if (stockDisplay) {
                stockDisplay.textContent = stockCount > 0 ? `${stockCount} in stock — Ready to ship` : 'Out of stock';
                stockDisplay.className = stockCount > 0 ? 'text-xs font-medium text-emerald-400' : 'text-xs font-medium text-rose-400';
            }
            if (addToCartBtn) {
                addToCartBtn.disabled = stockCount <= 0;
            }
            if (productWhatsappLink) {
                const waNumber = productWhatsappLink.getAttribute('data-wa-number') || '923001234567';
                const productName = productWhatsappLink.getAttribute('data-product-name') || 'Product';
                const details = [variantName, priceText].filter(Boolean).join(' - ');
                const msg = `Assalam o Alaikum Titan Iron! I want to order: ${productName}${details ? ` (${details})` : ''}`;
                productWhatsappLink.setAttribute('href', `https://wa.me/${waNumber}?text=${encodeURIComponent(msg)}`);
            }
        };

        variantRadios.forEach((radio) => {
            radio.addEventListener('change', () => syncVariantMeta(radio));
            if (radio.checked) {
                syncVariantMeta(radio);
            }
        });
    }

    // Coaching package pre-selection buttons
    const coachingPackageSelect = document.querySelector('#coaching-package');
    const coachingNameInput = document.querySelector('#coaching-name');
    document.querySelectorAll('[data-select-coaching-package]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const pkg = btn.getAttribute('data-select-coaching-package');
            if (coachingPackageSelect && pkg) {
                coachingPackageSelect.value = pkg;
            }
            if (coachingNameInput) {
                coachingNameInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
                setTimeout(() => coachingNameInput.focus(), 350);
            }
        });
    });

    // Interactive Size & Fit Guide Modal
    const sizeGuideModal = document.querySelector('[data-size-guide-modal]');
    if (sizeGuideModal) {
        const sizeTabs = sizeGuideModal.querySelectorAll('[data-size-guide-tab]');
        const sizePanels = sizeGuideModal.querySelectorAll('[data-size-guide-panel]');
        const backdrop = sizeGuideModal.querySelector('[data-size-guide-backdrop]');

        const activateSizeTab = (tabKey) => {
            sizeTabs.forEach((tab) => {
                const active = tab.getAttribute('data-size-guide-tab') === tabKey;
                tab.classList.toggle('border-gold', active);
                tab.classList.toggle('text-gold', active);
                tab.classList.toggle('border-transparent', !active);
                tab.classList.toggle('text-stone', !active);
                tab.setAttribute('aria-selected', String(active));
            });
            sizePanels.forEach((panel) => {
                panel.classList.toggle('hidden', panel.getAttribute('data-size-guide-panel') !== tabKey);
            });
        };

        const openSizeGuide = (tabKey) => {
            activateSizeTab(tabKey || 'apparel');
            sizeGuideModal.classList.remove('hidden');
            sizeGuideModal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        };

        const closeSizeGuide = () => {
            sizeGuideModal.classList.add('hidden');
            sizeGuideModal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        };

        document.querySelectorAll('[data-size-guide-open]').forEach((btn) => {
            btn.addEventListener('click', () => {
                openSizeGuide(btn.getAttribute('data-size-guide-open') || 'apparel');
            });
        });

        sizeGuideModal.querySelectorAll('[data-size-guide-close]').forEach((btn) => {
            btn.addEventListener('click', closeSizeGuide);
        });

        if (backdrop) {
            backdrop.addEventListener('click', closeSizeGuide);
        }

        sizeTabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                activateSizeTab(tab.getAttribute('data-size-guide-tab') || 'apparel');
            });
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !sizeGuideModal.classList.contains('hidden')) {
                closeSizeGuide();
            }
        });
    }
});
