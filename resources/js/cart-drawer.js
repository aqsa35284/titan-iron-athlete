export function initCartDrawerAndWishlist() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const drawer = document.querySelector('[data-cart-drawer]');
    const itemsEl = drawer?.querySelector('[data-cart-drawer-items]');
    const bannerEl = drawer?.querySelector('[data-cart-drawer-banner]');
    const shippingEl = drawer?.querySelector('[data-cart-drawer-shipping]');
    const subtotalEl = drawer?.querySelector('[data-cart-drawer-subtotal]');
    const discountRowEl = drawer?.querySelector('[data-cart-drawer-discount-row]');
    const couponEl = drawer?.querySelector('[data-cart-drawer-coupon]');
    const discountEl = drawer?.querySelector('[data-cart-drawer-discount]');
    const shippingCostEl = drawer?.querySelector('[data-cart-drawer-shipping-cost]');
    const totalEl = drawer?.querySelector('[data-cart-drawer-total]');

    const updateCartBadges = (count) => {
        document.querySelectorAll('[data-nav-cart-count]').forEach((el) => {
            el.textContent = String(count);
        });
    };

    const showBanner = (text, isError = false) => {
        if (!bannerEl) return;
        if (!text) {
            bannerEl.classList.add('hidden');
            return;
        }
        bannerEl.textContent = text;
        bannerEl.classList.remove('hidden', 'border-emerald-500/40', 'bg-emerald-950/60', 'text-emerald-200', 'border-rose-500/40', 'bg-rose-950/60', 'text-rose-200');
        if (isError) {
            bannerEl.classList.add('border-rose-500/40', 'bg-rose-950/60', 'text-rose-200');
        } else {
            bannerEl.classList.add('border-emerald-500/40', 'bg-emerald-950/60', 'text-emerald-200');
        }
    };

    const escapeHtml = (value) => String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');

    const renderCart = (payload, toastText = '') => {
        updateCartBadges(payload.item_count ?? 0);
        if (toastText) {
            showBanner(toastText, false);
        }

        if (subtotalEl) subtotalEl.textContent = payload.subtotal_formatted || 'Rs. 0';
        if (shippingCostEl) shippingCostEl.textContent = payload.shipping_formatted || 'FREE';
        if (totalEl) totalEl.textContent = payload.total_formatted || 'Rs. 0';

        if (discountRowEl) {
            const hasDiscount = (payload.discount_cents || 0) > 0;
            discountRowEl.classList.toggle('hidden', !hasDiscount);
            if (couponEl) couponEl.textContent = payload.coupon_code || '';
            if (discountEl) discountEl.textContent = `− ${payload.discount_formatted || 'Rs. 0'}`;
        }

        if (shippingEl) {
            if ((payload.item_count || 0) === 0) {
                shippingEl.classList.add('hidden');
            } else {
                shippingEl.classList.remove('hidden');
                if ((payload.free_shipping_remaining_cents || 0) > 0) {
                    shippingEl.innerHTML = `Add <strong class="text-gold">${escapeHtml(payload.free_shipping_remaining_formatted)}</strong> more for free express shipping.`;
                } else {
                    shippingEl.innerHTML = '<span class="text-emerald-300 font-medium">Complimentary express shipping unlocked.</span>';
                }
            }
        }

        if (!itemsEl) return;
        const list = Array.isArray(payload.items) ? payload.items : [];
        if (list.length === 0) {
            itemsEl.innerHTML = `
                <div class="text-center py-12 space-y-3">
                    <p class="text-ivory font-semibold">Your gear bag is empty</p>
                    <p class="text-xs text-stone">Add gym equipment, apparel, or nutrition formulas to get started.</p>
                </div>
            `;
            return;
        }

        itemsEl.innerHTML = list.map((line) => `
            <div class="flex gap-3.5 rounded-xl border border-white/10 bg-surface p-3">
                <a href="${escapeHtml(line.url)}" class="w-16 h-16 rounded-lg overflow-hidden bg-charcoal shrink-0 border border-white/10">
                    <img src="${escapeHtml(line.image_url)}" alt="${escapeHtml(line.name)}" class="w-full h-full object-cover">
                </a>
                <div class="flex-1 min-w-0 space-y-1">
                    <a href="${escapeHtml(line.url)}" class="text-sm font-semibold text-ivory hover:text-gold block truncate">${escapeHtml(line.name)}</a>
                    ${line.variant_name ? `<p class="text-[11px] text-gold truncate">${escapeHtml(line.variant_name)}</p>` : ''}
                    <div class="flex items-center justify-between gap-2 pt-1">
                        <div class="inline-flex items-center rounded-lg border border-white/15 bg-charcoal overflow-hidden text-xs">
                            <button type="button" data-drawer-qty="${escapeHtml(line.key)}" data-next-qty="${line.quantity - 1}" class="px-2 py-1 text-stone hover:text-ivory cursor-pointer">&minus;</button>
                            <span class="px-2 py-1 text-ivory font-semibold">${line.quantity}</span>
                            <button type="button" data-drawer-qty="${escapeHtml(line.key)}" data-next-qty="${line.quantity + 1}" class="px-2 py-1 text-stone hover:text-ivory cursor-pointer">+</button>
                        </div>
                        <span class="text-xs font-bold text-ivory">${escapeHtml(line.line_total_formatted)}</span>
                        <button type="button" data-drawer-remove="${escapeHtml(line.key)}" class="text-[10px] uppercase font-semibold text-rose-400 hover:underline cursor-pointer">Remove</button>
                    </div>
                </div>
            </div>
        `).join('');
    };

    const openDrawer = () => {
        if (!drawer) return;
        drawer.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    };

    const closeDrawer = () => {
        if (!drawer) return;
        drawer.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    };

    const fetchCartJson = async () => {
        const res = await fetch('/cart/json', {
            headers: { Accept: 'application/json' },
        });
        if (!res.ok) return;
        const data = await res.json();
        renderCart(data);
    };

    document.querySelectorAll('[data-cart-drawer-open]').forEach((trigger) => {
        trigger.addEventListener('click', (e) => {
            if (!drawer) return;
            e.preventDefault();
            showBanner('');
            openDrawer();
            fetchCartJson();
        });
    });

    drawer?.querySelector('[data-cart-drawer-backdrop]')?.addEventListener('click', closeDrawer);
    drawer?.querySelector('[data-cart-drawer-close]')?.addEventListener('click', closeDrawer);

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && drawer && !drawer.classList.contains('hidden')) {
            closeDrawer();
        }
    });

    // Delegate qty & remove actions inside drawer
    itemsEl?.addEventListener('click', async (e) => {
        const qtyBtn = e.target.closest('[data-drawer-qty]');
        if (qtyBtn) {
            const key = qtyBtn.getAttribute('data-drawer-qty');
            const nextQty = Number(qtyBtn.getAttribute('data-next-qty'));
            const res = await fetch(`/cart/items/${encodeURIComponent(key)}`, {
                method: 'PATCH',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ quantity: Math.max(0, nextQty) }),
            });
            const data = await res.json();
            if (!res.ok) {
                const msg = data?.errors?.quantity?.[0] || data?.message || 'Unable to update quantity.';
                showBanner(msg, true);
                return;
            }
            renderCart(data, data.message || 'Bag updated.');
            return;
        }

        const rmBtn = e.target.closest('[data-drawer-remove]');
        if (rmBtn) {
            const key = rmBtn.getAttribute('data-drawer-remove');
            const res = await fetch(`/cart/items/${encodeURIComponent(key)}`, {
                method: 'DELETE',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
            });
            if (res.ok) {
                const data = await res.json();
                renderCart(data, data.message || 'Item removed.');
            }
        }
    });

    // Intercept AJAX add-to-bag forms (product detail + quick add on cards)
    document.addEventListener('submit', async (e) => {
        const form = e.target.closest('[data-ajax-cart-form], [data-quick-add-form]');
        if (!form || !drawer) return;

        e.preventDefault();
        const formData = new FormData(form);
        const submitBtn = form.querySelector('button[type="submit"]');
        if (submitBtn) submitBtn.disabled = true;

        try {
            const res = await fetch(form.getAttribute('action') || '/cart/items', {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: formData,
            });
            const data = await res.json();
            openDrawer();
            if (!res.ok) {
                const firstErr = data?.errors ? Object.values(data.errors)[0]?.[0] : null;
                showBanner(firstErr || data?.message || 'Could not add item to bag.', true);
                await fetchCartJson();
                return;
            }
            renderCart(data, data.message || 'Added to your gear bag.');
        } catch {
            form.submit();
        } finally {
            if (submitBtn) submitBtn.disabled = false;
        }
    });

    // Wishlist heart toggle buttons
    document.addEventListener('click', async (e) => {
        const btn = e.target.closest('[data-wishlist-toggle]');
        if (!btn) return;

        e.preventDefault();
        const url = btn.getAttribute('data-wishlist-url');
        const productId = btn.getAttribute('data-product-id');
        if (!url) return;

        btn.disabled = true;
        try {
            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
            });
            if (!res.ok) return;
            const data = await res.json();

            document.querySelectorAll('[data-nav-wishlist-count]').forEach((el) => {
                el.textContent = String(data.count ?? 0);
            });

            document.querySelectorAll(`[data-wishlist-toggle][data-product-id="${productId}"]`).forEach((node) => {
                node.setAttribute('aria-pressed', String(Boolean(data.wishlisted)));
                const svg = node.querySelector('svg');
                const label = node.querySelector('[data-wishlist-label]');
                if (data.wishlisted) {
                    node.classList.add('text-gold', 'border-gold/60');
                    node.classList.remove('text-stone');
                    if (svg) svg.setAttribute('fill', 'currentColor');
                    if (label) label.textContent = 'Saved';
                } else {
                    node.classList.remove('text-gold', 'border-gold/60');
                    node.classList.add('text-stone');
                    if (svg) svg.setAttribute('fill', 'none');
                    if (label) label.textContent = 'Save';
                }
            });
        } finally {
            btn.disabled = false;
        }
    });
}
