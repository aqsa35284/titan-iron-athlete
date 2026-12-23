<div
    data-cart-drawer
    class="fixed inset-0 z-[90] hidden"
    role="dialog"
    aria-modal="true"
    aria-label="Shopping Bag Drawer"
>
    <div data-cart-drawer-backdrop class="fixed inset-0 bg-black/75 backdrop-blur-sm"></div>

    <aside class="fixed right-0 top-0 bottom-0 w-full max-w-md bg-obsidian border-l border-white/15 shadow-2xl flex flex-col">
        <div class="px-6 py-5 border-b border-white/10 flex items-center justify-between gap-4">
            <div>
                <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-gold">Titan Iron Bag</p>
                <h2 class="font-display text-2xl tracking-wide text-ivory leading-none mt-0.5">
                    YOUR GEAR BAG (<span data-nav-cart-count>{{ $navCartCount ?? 0 }}</span>)
                </h2>
            </div>
            <button type="button" data-cart-drawer-close aria-label="Close bag drawer" class="p-2 rounded-lg border border-white/15 text-stone hover:text-ivory hover:border-gold/50 cursor-pointer transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div data-cart-drawer-banner class="hidden mx-6 mt-4 rounded-lg border border-emerald-500/40 bg-emerald-950/60 px-3.5 py-2 text-xs text-emerald-200"></div>
        <div data-cart-drawer-shipping class="mx-6 mt-4 rounded-lg border border-white/10 bg-surface px-3.5 py-2.5 text-xs text-stone"></div>

        <div data-cart-drawer-items class="flex-1 overflow-y-auto px-6 py-4 space-y-4">
            <p class="text-sm text-stone text-center py-10">Loading your gear bag...</p>
        </div>

        <div class="border-t border-white/10 bg-charcoal/90 p-6 space-y-4">
            <dl class="space-y-1.5 text-sm">
                <div class="flex justify-between text-stone">
                    <dt>Subtotal</dt>
                    <dd data-cart-drawer-subtotal class="text-ivory font-medium">Rs. 0</dd>
                </div>
                <div data-cart-drawer-discount-row class="hidden flex justify-between text-emerald-400">
                    <dt>Discount (<span data-cart-drawer-coupon></span>)</dt>
                    <dd data-cart-drawer-discount class="font-semibold">&minus; Rs. 0</dd>
                </div>
                <div class="flex justify-between text-stone">
                    <dt>Shipping</dt>
                    <dd data-cart-drawer-shipping-cost class="text-ivory font-medium">FREE</dd>
                </div>
                <div class="flex justify-between text-base font-bold text-ivory border-t border-white/10 pt-2.5">
                    <dt>Estimated Total</dt>
                    <dd data-cart-drawer-total class="text-gold-bright">Rs. 0</dd>
                </div>
            </dl>

            <div class="grid grid-cols-2 gap-3">
                <a href="{{ route('cart.index') }}" class="text-center px-4 py-3 rounded-lg border border-white/15 text-xs font-semibold uppercase tracking-wider text-ivory hover:border-gold/60 transition">
                    Full Bag
                </a>
                <a href="{{ route('checkout.index') }}" class="text-center px-4 py-3 rounded-lg bg-gradient-to-r from-gold-deep via-gold to-gold-bright text-obsidian text-xs font-bold uppercase tracking-wider hover:brightness-110 transition">
                    Checkout
                </a>
            </div>
        </div>
    </aside>
</div>
