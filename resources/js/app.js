const state = {
    activeView: 'storefront',
    search: '',
    category: 'all',
    storeFilter: 'all',
    activeSellerStoreId: 'store_noandish',
    activeSellerTab: 'products',
    cart: [],
    catalogProducts: [],
};

function escapeHtml(value) {
    return String(value ?? '')
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#39;');
}

function formatToman(amount) {
    const num = Number(amount) || 0;
    return `${num.toLocaleString('fa-IR')} تومان`;
}

function formatNumber(num) {
    return (Number(num) || 0).toLocaleString('fa-IR');
}

function showToast(message, variant = 'success') {
    const wrapper = document.getElementById('global-toast');
    const box = document.getElementById('global-toast-box');
    const text = document.getElementById('global-toast-text');
    if (!wrapper || !box || !text) return;

    text.textContent = message;
    box.className =
        variant === 'error'
            ? 'flex items-center justify-between gap-4 rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-900 dark:border-red-900/60 dark:bg-red-950/50 dark:text-red-200'
            : 'flex items-center justify-between gap-4 rounded-lg border border-teal-300 bg-teal-50 px-4 py-3 text-sm text-teal-900 dark:border-teal-900/60 dark:bg-teal-950/50 dark:text-teal-200';
    wrapper.classList.remove('hidden');
}

function hideToast() {
    document.getElementById('global-toast')?.classList.add('hidden');
}

async function apiJson(url, options = {}) {
    const response = await fetch(url, options);
    const data = await response.json().catch(() => ({}));
    if (!response.ok) {
        const err = new Error(data.message || 'خطا در ارتباط با سرور');
        err.status = response.status;
        err.code = data.error;
        err.details = data.details;
        throw err;
    }
    return data;
}

// Theme Management
function syncThemeLabel() {
    const label = document.getElementById('theme-toggle-label');
    if (!label) return;
    const isDark = document.documentElement.classList.contains('dark');
    label.textContent = isDark ? 'حالت روز' : 'حالت شب';
}

function toggleTheme() {
    const root = document.documentElement;
    const nextDark = !root.classList.contains('dark');
    root.classList.toggle('dark', nextDark);
    try {
        localStorage.setItem('taraz_theme', nextDark ? 'dark' : 'light');
    } catch (_) {}
    syncThemeLabel();
}

// Navigation
const VIEW_TITLES = {
    storefront: 'تراز بازار / ویترین فروشگاه',
    seller: 'تراز بازار / پنل فروشنده و حسابدار',
    admin: 'تراز بازار / کنسول مدیریت پلتفرم',
    invoices: 'تراز بازار / فاکتورهای رسمی',
};

function switchView(viewName) {
    state.activeView = viewName;
    for (const id of ['storefront', 'seller', 'admin', 'invoices']) {
        const el = document.getElementById(`view-${id}`);
        if (el) el.classList.toggle('hidden', id !== viewName);
    }

    document.querySelectorAll('.nav-link').forEach((btn) => {
        const active = btn.dataset.navView === viewName;
        btn.classList.toggle('text-zinc-950', active);
        btn.classList.toggle('dark:text-white', active);
        btn.classList.toggle('border-teal-700', active);
        btn.classList.toggle('dark:border-teal-400', active);
        btn.classList.toggle('text-zinc-600', !active);
        btn.classList.toggle('dark:text-zinc-400', !active);
        btn.classList.toggle('border-transparent', !active);
    });

    document.querySelectorAll('.nav-link-mobile').forEach((btn) => {
        const active = btn.dataset.navView === viewName;
        btn.classList.toggle('bg-white', active);
        btn.classList.toggle('text-zinc-950', active);
        btn.classList.toggle('shadow-xs', active);
        btn.classList.toggle('dark:bg-zinc-800', active);
        btn.classList.toggle('dark:text-white', active);
        btn.classList.toggle('text-zinc-600', !active);
        btn.classList.toggle('dark:text-zinc-400', !active);
    });

    const breadcrumb = document.getElementById('workspace-breadcrumb');
    if (breadcrumb) breadcrumb.textContent = VIEW_TITLES[viewName] || 'تراز بازار';

    if (viewName === 'storefront') loadStorefront();
    if (viewName === 'seller') loadSellerWorkspace();
    if (viewName === 'admin') loadAdminOverview();
    if (viewName === 'invoices') loadInvoices();
}

// Storefront
async function loadStorefront() {
    const params = new URLSearchParams();
    if (state.search) params.set('search', state.search);
    if (state.category !== 'all') params.set('category', state.category);
    if (state.storeFilter !== 'all') params.set('storeId', state.storeFilter);

    const data = await apiJson(`/api/storefront?${params.toString()}`);
    state.catalogProducts = data.products;

    const storeSelect = document.getElementById('storefront-store-filter');
    if (storeSelect) {
        const currentVal = state.storeFilter;
        storeSelect.innerHTML =
            '<option value="all">همه فروشگاه‌های فعال</option>' +
            data.stores
                .map((s) => `<option value="${escapeHtml(s.id)}">${escapeHtml(s.name)}</option>`)
                .join('');
        storeSelect.value = data.stores.some((s) => s.id === currentVal) ? currentVal : 'all';
    }

    const catContainer = document.getElementById('storefront-categories');
    if (catContainer) {
        const categories = ['all', ...data.categories];
        catContainer.innerHTML = categories
            .map((cat) => {
                const isActive = state.category === cat;
                const label = cat === 'all' ? 'همه دسته‌ها' : cat;
                return `<button type="button" data-category="${escapeHtml(cat)}" class="cat-filter-btn px-3.5 py-1.5 text-xs font-medium rounded-lg border transition-colors whitespace-nowrap shrink-0 cursor-pointer ${
                    isActive
                        ? 'border-teal-700 bg-teal-700 text-white'
                        : 'border-stone-200 bg-white text-zinc-700 hover:bg-stone-100 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-300 dark:hover:bg-zinc-800'
                }">${escapeHtml(label)}</button>`;
            })
            .join('');
    }

    const grid = document.getElementById('storefront-products');
    if (!grid) return;

    if (data.products.length === 0) {
        grid.innerHTML = `
            <div class="col-span-full rounded-xl border border-stone-200 bg-white p-12 text-center dark:border-zinc-800 dark:bg-zinc-900 space-y-3">
                <p class="text-base font-semibold text-zinc-900 dark:text-white">کالایی با این فیلتر یافت نشد</p>
                <p class="text-sm text-zinc-500 dark:text-zinc-400">عبارت جستجو را تغییر دهید یا فیلتر فروشگاه را بازنشانی کنید.</p>
                <button type="button" id="reset-storefront-filters" class="inline-flex items-center rounded-lg border border-stone-300 px-4 py-2 text-xs font-medium text-zinc-800 hover:bg-stone-100 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-800 cursor-pointer">بازنشانی فیلترها</button>
            </div>
        `;
        return;
    }

    grid.innerHTML = data.products
        .map((product) => {
            const outOfStock = product.stock <= 0;
            return `
            <article class="group flex flex-col justify-between rounded-xl border border-stone-200 bg-white overflow-hidden transition-transform duration-200 hover:-translate-y-0.5 dark:border-zinc-800 dark:bg-zinc-900">
                <div>
                    <div class="relative aspect-[4/3] w-full overflow-hidden bg-stone-100 dark:bg-zinc-800">
                        <img
                            src="${escapeHtml(product.imageUrl)}"
                            alt="${escapeHtml(product.title)}"
                            referrerPolicy="no-referrer"
                            class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.02]"
                            onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');"
                        />
                        <div class="hidden absolute inset-0 flex items-center justify-center bg-stone-200 dark:bg-zinc-800 p-4 text-center text-xs text-zinc-500 dark:text-zinc-400">
                            ${escapeHtml(product.title)}
                        </div>
                    </div>
                    <div class="p-5 space-y-2">
                        <div class="flex items-center gap-2 text-xs text-zinc-500 dark:text-zinc-400">
                            <span>${escapeHtml(product.category)}</span>
                            <span aria-hidden="true">·</span>
                            <span class="truncate">${escapeHtml(product.storeName)}</span>
                        </div>
                        <h3 class="text-base font-semibold text-zinc-950 dark:text-white leading-snug">${escapeHtml(product.title)}</h3>
                    </div>
                </div>
                <div class="flex items-center justify-between gap-4 border-t border-stone-100 px-5 py-4 dark:border-zinc-800">
                    <div>
                        <p class="text-sm font-bold text-zinc-950 dark:text-white tabular-nums">${formatToman(product.price)}</p>
                        <p class="text-xs text-zinc-500 dark:text-zinc-400 tabular-nums">${
                            outOfStock ? 'ناموجود' : `${formatNumber(product.stock)} عدد موجود`
                        }</p>
                    </div>
                    <button
                        type="button"
                        data-add-cart="${escapeHtml(product.id)}"
                        ${outOfStock ? 'disabled' : ''}
                        class="rounded-lg bg-zinc-900 px-4 py-2 text-xs font-medium text-white hover:bg-teal-700 disabled:opacity-40 disabled:cursor-not-allowed dark:bg-zinc-100 dark:text-zinc-950 dark:hover:bg-teal-600 dark:hover:text-white transition-colors whitespace-nowrap shrink-0 cursor-pointer"
                    >
                        ${outOfStock ? 'ناموجود' : 'افزودن به سبد'}
                    </button>
                </div>
            </article>
        `;
        })
        .join('');
}

// Cart & Checkout
function saveCart() {
    const count = state.cart.reduce((sum, item) => sum + item.quantity, 0);
    const badge = document.getElementById('cart-count');
    if (badge) badge.textContent = `(${formatNumber(count)})`;
    renderCartDrawer();
}

function addToCart(productId) {
    const product = state.catalogProducts.find((p) => p.id === productId);
    if (!product || product.stock <= 0) return;

    const existing = state.cart.find((item) => item.productId === productId);
    if (existing) {
        if (existing.quantity >= product.stock) {
            showToast(`حداکثر موجودی «${product.title}» (${formatNumber(product.stock)} عدد) در سبد شماست.`, 'error');
            return;
        }
        existing.quantity += 1;
    } else {
        state.cart.push({
            productId: product.id,
            title: product.title,
            storeName: product.storeName,
            price: product.price,
            maxStock: product.stock,
            quantity: 1,
        });
    }
    saveCart();
    showToast(`«${product.title}» به سبد خرید اضافه شد.`);
}

function renderCartDrawer() {
    const container = document.getElementById('cart-items-container');
    const subtotalEl = document.getElementById('cart-subtotal');
    const vatEl = document.getElementById('cart-vat');
    const totalEl = document.getElementById('cart-total');
    const submitBtn = document.getElementById('checkout-submit-btn');

    if (!container || !subtotalEl || !vatEl || !totalEl) return;

    if (state.cart.length === 0) {
        container.innerHTML = `
            <div class="py-12 text-center space-y-2">
                <p class="text-sm font-medium text-zinc-900 dark:text-white">سبد خرید شما خالی است</p>
                <p class="text-xs text-zinc-500 dark:text-zinc-400">از ویترین فروشگاه کالا انتخاب کنید تا فاکتور رسمی صادر شود.</p>
            </div>
        `;
        subtotalEl.textContent = formatToman(0);
        vatEl.textContent = formatToman(0);
        totalEl.textContent = formatToman(0);
        if (submitBtn) submitBtn.disabled = true;
        return;
    }

    if (submitBtn) submitBtn.disabled = false;

    const subtotal = state.cart.reduce((sum, item) => sum + item.price * item.quantity, 0);
    const vat = Math.round(subtotal * 0.09);
    const total = subtotal + vat;

    subtotalEl.textContent = formatToman(subtotal);
    vatEl.textContent = formatToman(vat);
    totalEl.textContent = formatToman(total);

    container.innerHTML = state.cart
        .map(
            (item) => `
        <div class="flex items-start justify-between gap-4 border-b border-stone-200 pb-4 dark:border-zinc-800">
            <div class="space-y-1">
                <p class="text-sm font-semibold text-zinc-950 dark:text-white">${escapeHtml(item.title)}</p>
                <p class="text-xs text-zinc-500 dark:text-zinc-400">${escapeHtml(item.storeName)}</p>
                <p class="text-xs font-medium text-zinc-700 dark:text-zinc-300 tabular-nums">${formatToman(item.price)} × ${formatNumber(item.quantity)}</p>
            </div>
            <div class="flex items-center gap-1.5 shrink-0">
                <button type="button" data-cart-dec="${escapeHtml(item.productId)}" class="h-8 w-8 rounded-md border border-stone-300 text-sm hover:bg-stone-100 dark:border-zinc-700 dark:hover:bg-zinc-800 cursor-pointer">-</button>
                <span class="w-6 text-center text-xs font-mono tabular-nums">${formatNumber(item.quantity)}</span>
                <button type="button" data-cart-inc="${escapeHtml(item.productId)}" class="h-8 w-8 rounded-md border border-stone-300 text-sm hover:bg-stone-100 dark:border-zinc-700 dark:hover:bg-zinc-800 cursor-pointer">+</button>
            </div>
        </div>
    `
        )
        .join('');
}

// Seller Workspace
function switchSellerTab(tabName) {
    state.activeSellerTab = tabName;
    for (const id of ['products', 'ledger', 'customers']) {
        document.getElementById(`seller-panel-${id}`)?.classList.toggle('hidden', id !== tabName);
    }
    document.querySelectorAll('.seller-tab-btn').forEach((btn) => {
        const active = btn.dataset.sellerTab === tabName;
        btn.classList.toggle('bg-white', active);
        btn.classList.toggle('text-zinc-950', active);
        btn.classList.toggle('shadow-xs', active);
        btn.classList.toggle('dark:bg-zinc-900', active);
        btn.classList.toggle('dark:text-white', active);
        btn.classList.toggle('text-zinc-600', !active);
        btn.classList.toggle('dark:text-zinc-400', !active);
    });
}

async function loadSellerWorkspace() {
    document.querySelectorAll('.tenant-switch-btn').forEach((btn) => {
        const active = btn.dataset.storeId === state.activeSellerStoreId;
        btn.classList.toggle('bg-white', active);
        btn.classList.toggle('text-zinc-950', active);
        btn.classList.toggle('shadow-xs', active);
        btn.classList.toggle('dark:bg-zinc-900', active);
        btn.classList.toggle('dark:text-white', active);
        btn.classList.toggle('text-zinc-600', !active);
        btn.classList.toggle('dark:text-zinc-400', !active);
    });

    const suspendedBox = document.getElementById('seller-suspended-state');
    const activeContent = document.getElementById('seller-active-content');
    const errBox = document.getElementById('add-product-error');
    if (errBox) errBox.classList.add('hidden');

    try {
        const data = await apiJson('/api/seller/workspace', {
            headers: { 'X-Store-Id': state.activeSellerStoreId },
        });
        suspendedBox?.classList.add('hidden');
        activeContent?.classList.remove('hidden');

        document.getElementById('seller-kpi-revenue').textContent = formatToman(data.ledger.totalRevenue);
        document.getElementById('seller-kpi-paid').textContent = formatToman(data.ledger.paidRevenue);
        document.getElementById('seller-kpi-vat').textContent = formatToman(data.ledger.totalVat);
        document.getElementById('seller-kpi-quota').textContent = data.store.productLimit
            ? `${formatNumber(data.store.productCount)} / ${formatNumber(data.store.productLimit)}`
            : `${formatNumber(data.store.productCount)} / نامحدود`;

        // Products table
        const prodTbody = document.getElementById('seller-products-tbody');
        if (prodTbody) {
            prodTbody.innerHTML = data.products
                .map(
                    (p) => `
                <tr class="hover:bg-stone-50 dark:hover:bg-zinc-800/40">
                    <td class="px-5 py-3.5 font-mono text-xs text-zinc-600 dark:text-zinc-400">${escapeHtml(p.sku)}</td>
                    <td class="px-5 py-3.5 font-medium text-zinc-950 dark:text-white">${escapeHtml(p.title)}</td>
                    <td class="px-5 py-3.5 text-zinc-600 dark:text-zinc-300">${escapeHtml(p.category)}</td>
                    <td class="px-5 py-3.5 font-medium tabular-nums">${formatToman(p.price)}</td>
                    <td class="px-5 py-3.5 tabular-nums">${formatNumber(p.stock)}</td>
                    <td class="px-5 py-3.5">
                        <button type="button" data-delete-product="${escapeHtml(p.id)}" class="text-xs font-medium text-red-700 hover:underline dark:text-red-400 cursor-pointer">حذف</button>
                    </td>
                </tr>
            `
                )
                .join('');
        }

        // Ledger table
        const ledgerTbody = document.getElementById('seller-ledger-tbody');
        if (ledgerTbody) {
            if (data.invoices.length === 0) {
                ledgerTbody.innerHTML = '<tr><td colspan="8" class="px-5 py-8 text-center text-sm text-zinc-500">هنوز فاکتوری برای این فروشگاه ثبت نشده است.</td></tr>';
            } else {
                ledgerTbody.innerHTML = data.invoices
                    .map(
                        (inv) => `
                    <tr class="hover:bg-stone-50 dark:hover:bg-zinc-800/40">
                        <td class="px-5 py-3.5 font-mono text-xs">${escapeHtml(inv.invoiceNumber)}</td>
                        <td class="px-5 py-3.5">${escapeHtml(inv.customerName)}</td>
                        <td class="px-5 py-3.5 font-mono text-xs text-zinc-500">${escapeHtml(inv.issuedAt)}</td>
                        <td class="px-5 py-3.5 tabular-nums">${formatToman(inv.subtotal)}</td>
                        <td class="px-5 py-3.5 tabular-nums">${formatToman(inv.vatAmount)}</td>
                        <td class="px-5 py-3.5 font-semibold tabular-nums">${formatToman(inv.totalAmount)}</td>
                        <td class="px-5 py-3.5 font-medium ${inv.status === 'paid' ? 'text-emerald-700 dark:text-emerald-400' : 'text-amber-700 dark:text-amber-400'}">
                            ${inv.status === 'paid' ? 'تسویه‌شده' : 'در انتظار تسویه'}
                        </td>
                        <td class="px-5 py-3.5">
                            ${
                                inv.status === 'pending'
                                    ? `<button type="button" data-settle-invoice="${escapeHtml(inv.id)}" class="text-xs font-medium text-teal-700 hover:underline dark:text-teal-400 cursor-pointer">ثبت تسویه</button>`
                                    : '<span class="text-xs text-zinc-400">—</span>'
                            }
                        </td>
                    </tr>
                `
                    )
                    .join('');
            }
        }

        // Customers table
        const custTbody = document.getElementById('seller-customers-tbody');
        if (custTbody) {
            if (data.customers.length === 0) {
                custTbody.innerHTML = '<tr><td colspan="4" class="px-5 py-8 text-center text-sm text-zinc-500">مشتری ثبت‌شده‌ای وجود ندارد.</td></tr>';
            } else {
                custTbody.innerHTML = data.customers
                    .map(
                        (c) => `
                    <tr class="hover:bg-stone-50 dark:hover:bg-zinc-800/40">
                        <td class="px-5 py-3.5 font-medium">${escapeHtml(c.name)}</td>
                        <td class="px-5 py-3.5 font-mono text-xs">${escapeHtml(c.phone)}</td>
                        <td class="px-5 py-3.5 tabular-nums">${formatNumber(c.invoiceCount)}</td>
                        <td class="px-5 py-3.5 font-semibold tabular-nums">${formatToman(c.totalSpent)}</td>
                    </tr>
                `
                    )
                    .join('');
            }
        }
    } catch (err) {
        if (err.status === 403) {
            activeContent?.classList.add('hidden');
            suspendedBox?.classList.remove('hidden');
            const msgEl = document.getElementById('seller-suspended-message');
            if (msgEl) msgEl.textContent = err.message;
        } else {
            showToast(err.message, 'error');
        }
    }
}

// Admin Console
async function loadAdminOverview() {
    const data = await apiJson('/api/admin/overview');
    document.getElementById('admin-kpi-total').textContent = formatNumber(data.metrics.totalStores);
    document.getElementById('admin-kpi-active').textContent = formatNumber(data.metrics.activeStores);
    document.getElementById('admin-kpi-suspended').textContent = formatNumber(data.metrics.suspendedStores);
    document.getElementById('admin-kpi-gmv').textContent = formatToman(data.metrics.totalGmv);

    const tbody = document.getElementById('admin-stores-tbody');
    if (!tbody) return;

    tbody.innerHTML = data.stores
        .map((store) => {
            const isFree = store.plan === 'free';
            const isSuspended = store.status === 'suspended';
            const nextPlan = isFree ? 'pro' : 'free';
            const nextStatus = isSuspended ? 'active' : 'suspended';

            return `
            <tr class="hover:bg-stone-50 dark:hover:bg-zinc-800/40">
                <td class="px-5 py-4">
                    <p class="font-semibold text-zinc-950 dark:text-white">${escapeHtml(store.name)}</p>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400">مالک: ${escapeHtml(store.ownerName)} · ${escapeHtml(store.category)}</p>
                </td>
                <td class="px-5 py-4 font-medium">${isFree ? 'رایگان (Free)' : 'حرفه‌ای (Pro)'}</td>
                <td class="px-5 py-4 tabular-nums">${
                    store.productLimit
                        ? `${formatNumber(store.productCount)} / ${formatNumber(store.productLimit)}`
                        : `${formatNumber(store.productCount)} / نامحدود`
                }</td>
                <td class="px-5 py-4 font-medium tabular-nums">${formatToman(store.revenue)}</td>
                <td class="px-5 py-4 font-medium ${isSuspended ? 'text-red-700 dark:text-red-400' : 'text-emerald-700 dark:text-emerald-400'}">
                    ${isSuspended ? 'تعلیق‌شده (403)' : 'فعال'}
                </td>
                <td class="px-5 py-4">
                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" data-admin-plan="${escapeHtml(store.id)}" data-next-plan="${nextPlan}" class="rounded-md border border-stone-300 px-3 py-1.5 text-xs font-medium text-zinc-800 hover:bg-stone-100 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-800 whitespace-nowrap shrink-0 cursor-pointer">
                            ${isFree ? 'ارتقا به حرفه‌ای' : 'تغییر به رایگان'}
                        </button>
                        <button type="button" data-admin-status="${escapeHtml(store.id)}" data-next-status="${nextStatus}" class="rounded-md border px-3 py-1.5 text-xs font-medium whitespace-nowrap shrink-0 cursor-pointer ${
                            isSuspended
                                ? 'border-emerald-300 text-emerald-800 hover:bg-emerald-50 dark:border-emerald-800 dark:text-emerald-300 dark:hover:bg-emerald-950/40'
                                : 'border-red-300 text-red-700 hover:bg-red-50 dark:border-red-800 dark:text-red-300 dark:hover:bg-red-950/40'
                        }">
                            ${isSuspended ? 'رفع تعلیق' : 'تعلیق فروشگاه'}
                        </button>
                    </div>
                </td>
            </tr>
        `;
        })
        .join('');
}

// Invoices View
async function loadInvoices() {
    const data = await apiJson('/api/invoices');
    const list = document.getElementById('invoices-list');
    if (!list) return;

    if (data.invoices.length === 0) {
        list.innerHTML = '<div class="rounded-xl border border-stone-200 bg-white p-10 text-center text-sm text-zinc-500 dark:border-zinc-800 dark:bg-zinc-900">هنوز فاکتوری صادر نشده است.</div>';
        return;
    }

    list.innerHTML = data.invoices
        .map(
            (inv) => `
        <article class="rounded-xl border border-stone-200 bg-white p-6 dark:border-zinc-800 dark:bg-zinc-900 space-y-5">
            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-stone-200 pb-4 dark:border-zinc-800">
                <div class="space-y-1">
                    <p class="font-mono text-xs text-zinc-500 dark:text-zinc-400">${escapeHtml(inv.invoiceNumber)} · تاریخ: ${escapeHtml(inv.issuedAt)}</p>
                    <h2 class="text-lg font-bold text-zinc-950 dark:text-white">${escapeHtml(inv.storeName)}</h2>
                    <p class="text-xs text-zinc-600 dark:text-zinc-300">خریدار: ${escapeHtml(inv.customerName)} (${escapeHtml(inv.customerPhone)}) · ${escapeHtml(inv.customerAddress)}</p>
                </div>
                <div class="text-left">
                    <p class="text-xs font-medium ${inv.status === 'paid' ? 'text-emerald-700 dark:text-emerald-400' : 'text-amber-700 dark:text-amber-400'}">
                        ${inv.status === 'paid' ? 'وضعیت: تسویه‌شده' : 'وضعیت: در انتظار تسویه'}
                    </p>
                    <p class="mt-1 text-lg font-bold text-zinc-950 dark:text-white tabular-nums">${formatToman(inv.totalAmount)}</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-right text-sm">
                    <thead class="text-xs text-zinc-500 dark:text-zinc-400 border-b border-stone-100 dark:border-zinc-800">
                        <tr>
                            <th class="py-2 font-medium">کد SKU</th>
                            <th class="py-2 font-medium">شرح کالا</th>
                            <th class="py-2 font-medium">تعداد</th>
                            <th class="py-2 font-medium">قیمت واحد</th>
                            <th class="py-2 font-medium">جمع ردیف</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100 dark:divide-zinc-800">
                        ${inv.items
                            .map(
                                (item) => `
                            <tr>
                                <td class="py-2.5 font-mono text-xs text-zinc-500">${escapeHtml(item.sku)}</td>
                                <td class="py-2.5">${escapeHtml(item.title)}</td>
                                <td class="py-2.5 tabular-nums">${formatNumber(item.quantity)}</td>
                                <td class="py-2.5 tabular-nums">${formatToman(item.unitPrice)}</td>
                                <td class="py-2.5 font-medium tabular-nums">${formatToman(item.lineTotal)}</td>
                            </tr>
                        `
                            )
                            .join('')}
                    </tbody>
                </table>
            </div>

            <div class="flex flex-wrap justify-end gap-6 border-t border-stone-200 pt-4 text-xs text-zinc-600 dark:border-zinc-800 dark:text-zinc-300 tabular-nums">
                <span>جمع خالص: ${formatToman(inv.subtotal)}</span>
                <span>مالیات ۹٪: ${formatToman(inv.vatAmount)}</span>
                <span class="font-bold text-zinc-950 dark:text-white">مبلغ نهایی: ${formatToman(inv.totalAmount)}</span>
            </div>
        </article>
    `
        )
        .join('');
}

// Event Wiring
document.addEventListener('DOMContentLoaded', () => {
    syncThemeLabel();

    document.getElementById('theme-toggle-btn')?.addEventListener('click', toggleTheme);
    document.getElementById('global-toast-close')?.addEventListener('click', hideToast);

    document.body.addEventListener('click', async (event) => {
        const navBtn = event.target.closest('[data-nav-view]');
        if (navBtn) {
            switchView(navBtn.dataset.navView);
            return;
        }

        const catBtn = event.target.closest('[data-category]');
        if (catBtn) {
            state.category = catBtn.dataset.category;
            loadStorefront();
            return;
        }

        if (event.target.closest('#reset-storefront-filters')) {
            state.search = '';
            state.category = 'all';
            state.storeFilter = 'all';
            const searchInput = document.getElementById('storefront-search');
            if (searchInput) searchInput.value = '';
            loadStorefront();
            return;
        }

        const addCartBtn = event.target.closest('[data-add-cart]');
        if (addCartBtn) {
            addToCart(addCartBtn.dataset.addCart);
            return;
        }

        const incBtn = event.target.closest('[data-cart-inc]');
        if (incBtn) {
            const item = state.cart.find((i) => i.productId === incBtn.dataset.cartInc);
            if (item && item.quantity < item.maxStock) {
                item.quantity += 1;
                saveCart();
            }
            return;
        }

        const decBtn = event.target.closest('[data-cart-dec]');
        if (decBtn) {
            const idx = state.cart.findIndex((i) => i.productId === decBtn.dataset.cartDec);
            if (idx >= 0) {
                if (state.cart[idx].quantity > 1) {
                    state.cart[idx].quantity -= 1;
                } else {
                    state.cart.splice(idx, 1);
                }
                saveCart();
            }
            return;
        }

        const tenantBtn = event.target.closest('[data-store-id]');
        if (tenantBtn) {
            state.activeSellerStoreId = tenantBtn.dataset.storeId;
            loadSellerWorkspace();
            return;
        }

        const sellerTabBtn = event.target.closest('[data-seller-tab]');
        if (sellerTabBtn) {
            switchSellerTab(sellerTabBtn.dataset.sellerTab);
            return;
        }

        const delProdBtn = event.target.closest('[data-delete-product]');
        if (delProdBtn) {
            try {
                await apiJson(`/api/seller/products/${delProdBtn.dataset.deleteProduct}`, {
                    method: 'DELETE',
                    headers: { 'X-Store-Id': state.activeSellerStoreId },
                });
                showToast('کالا با موفقیت از فروشگاه حذف شد.');
                loadSellerWorkspace();
            } catch (err) {
                showToast(err.message, 'error');
            }
            return;
        }

        const settleBtn = event.target.closest('[data-settle-invoice]');
        if (settleBtn) {
            try {
                await apiJson(`/api/seller/invoices/${settleBtn.dataset.settleInvoice}/settle`, {
                    method: 'PATCH',
                    headers: { 'X-Store-Id': state.activeSellerStoreId },
                });
                showToast('تسویه فاکتور با موفقیت در دفتر کل ثبت شد.');
                loadSellerWorkspace();
            } catch (err) {
                showToast(err.message, 'error');
            }
            return;
        }

        const adminPlanBtn = event.target.closest('[data-admin-plan]');
        if (adminPlanBtn) {
            try {
                await apiJson(`/api/admin/stores/${adminPlanBtn.dataset.adminPlan}/plan`, {
                    method: 'PATCH',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ plan: adminPlanBtn.dataset.nextPlan }),
                });
                showToast('پلن اشتراک فروشگاه به‌روزرسانی شد.');
                loadAdminOverview();
            } catch (err) {
                showToast(err.message, 'error');
            }
            return;
        }

        const adminStatusBtn = event.target.closest('[data-admin-status]');
        if (adminStatusBtn) {
            try {
                await apiJson(`/api/admin/stores/${adminStatusBtn.dataset.adminStatus}/status`, {
                    method: 'PATCH',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ status: adminStatusBtn.dataset.nextStatus }),
                });
                showToast('وضعیت دسترسی فروشگاه با موفقیت تغییر یافت.');
                loadAdminOverview();
            } catch (err) {
                showToast(err.message, 'error');
            }
            return;
        }
    });

    document.getElementById('storefront-search')?.addEventListener('input', (e) => {
        state.search = e.target.value;
        loadStorefront();
    });

    document.getElementById('storefront-store-filter')?.addEventListener('change', (e) => {
        state.storeFilter = e.target.value;
        loadStorefront();
    });

    // Cart Drawer open/close
    const drawerBackdrop = document.getElementById('cart-drawer-backdrop');
    document.getElementById('open-cart-btn')?.addEventListener('click', () => {
        renderCartDrawer();
        drawerBackdrop?.classList.remove('hidden');
    });
    document.getElementById('close-cart-btn')?.addEventListener('click', () => {
        drawerBackdrop?.classList.add('hidden');
    });
    drawerBackdrop?.addEventListener('click', (e) => {
        if (e.target === drawerBackdrop) drawerBackdrop.classList.add('hidden');
    });

    // Checkout form
    document.getElementById('checkout-form')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (state.cart.length === 0) return;
        try {
            const data = await apiJson('/api/orders', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    customerName: document.getElementById('checkout-name').value,
                    customerPhone: document.getElementById('checkout-phone').value,
                    customerAddress: document.getElementById('checkout-address').value,
                    items: state.cart.map((i) => ({ productId: i.productId, quantity: i.quantity })),
                }),
            });
            state.cart = [];
            saveCart();
            drawerBackdrop?.classList.add('hidden');
            e.target.reset();
            const nums = data.invoices.map((inv) => inv.invoiceNumber).join('، ');
            showToast(`سفارش شما ثبت شد و فاکتور رسمی (${nums}) صادر گردید.`);
            switchView('invoices');
        } catch (err) {
            showToast(err.message, 'error');
        }
    });

    // Seller add product form
    const addForm = document.getElementById('add-product-form');
    const addErr = document.getElementById('add-product-error');
    document.getElementById('toggle-add-product-btn')?.addEventListener('click', () => {
        addErr?.classList.add('hidden');
        addForm?.classList.toggle('hidden');
    });
    document.getElementById('cancel-add-product-btn')?.addEventListener('click', () => {
        addForm?.classList.add('hidden');
    });
    addForm?.addEventListener('submit', async (e) => {
        e.preventDefault();
        addErr?.classList.add('hidden');
        try {
            await apiJson('/api/seller/products', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Store-Id': state.activeSellerStoreId,
                },
                body: JSON.stringify({
                    title: document.getElementById('prod-title').value,
                    category: document.getElementById('prod-category').value,
                    price: Number(document.getElementById('prod-price').value),
                    stock: Number(document.getElementById('prod-stock').value),
                }),
            });
            e.target.reset();
            addForm.classList.add('hidden');
            showToast('کالای جدید با موفقیت ثبت شد و در ویترین و انبار فعال است.');
            loadSellerWorkspace();
        } catch (err) {
            if (addErr) {
                addErr.textContent = `${err.code ? `[${err.code}] ` : ''}${err.message}`;
                addErr.classList.remove('hidden');
            } else {
                showToast(err.message, 'error');
            }
        }
    });

    document.getElementById('print-invoices-btn')?.addEventListener('click', () => {
        window.print();
    });

    // Initial boot
    switchSellerTab('products');
    switchView('storefront');
    saveCart();
});
