export class AppError extends Error {
    constructor(statusCode, code, message, details = null) {
        super(message);
        this.name = 'AppError';
        this.statusCode = statusCode;
        this.code = code;
        this.details = details;
    }
}

export const FREE_PLAN_PRODUCT_LIMIT = 50;
export const VAT_RATE = 0.09;

export function createTarazService() {
    const stores = new Map([
        [
            'store_sofalino',
            {
                id: 'store_sofalino',
                name: 'کارگاه سفال و سرامیک سفالینه',
                ownerName: 'مریم کاظمی',
                slug: 'sofalino',
                plan: 'pro',
                status: 'active',
                category: 'سرامیک و دکوراسیون',
                createdAt: '1405-01-15',
            },
        ],
        [
            'store_noandish',
            {
                id: 'store_noandish',
                name: 'استودیو چوب و نور نواندیش',
                ownerName: 'امیرحسین رضایی',
                slug: 'noandish',
                plan: 'free',
                status: 'active',
                category: 'روشنایی و تحریر',
                createdAt: '1405-03-04',
            },
        ],
        [
            'store_ava',
            {
                id: 'store_ava',
                name: 'فروشگاه نوشت‌افزار آوا',
                ownerName: 'سارا محمدی',
                slug: 'ava-stationery',
                plan: 'free',
                status: 'suspended',
                category: 'لوازم تحریر',
                createdAt: '1405-05-19',
            },
        ],
    ]);

    const products = new Map();

    const seedFeaturedProducts = [
        {
            id: 'prod_101',
            storeId: 'store_sofalino',
            sku: 'SOF-CER-101',
            title: 'گلدان سرامیکی دست‌ساز لعاب مات',
            category: 'سرامیک و دکور',
            price: 1850000,
            stock: 14,
            imageUrl: '/src/assets/images/product_ceramic_vase_1796799961395.jpg',
            featuredOnStorefront: true,
            createdAt: '1405-08-01',
        },
        {
            id: 'prod_102',
            storeId: 'store_sofalino',
            sku: 'SOF-KET-102',
            title: 'کتری دم‌آوری مس و مشکی مات',
            category: 'آشپزخانه و قهوه',
            price: 4200000,
            stock: 8,
            imageUrl: '/src/assets/images/product_copper_kettle_1796799962524.jpg',
            featuredOnStorefront: true,
            createdAt: '1405-08-05',
        },
        {
            id: 'prod_201',
            storeId: 'store_noandish',
            sku: 'NOA-LMP-201',
            title: 'چراغ رومیزی چوب گردو و برنج',
            category: 'روشنایی معماری',
            price: 6450000,
            stock: 6,
            imageUrl: '/src/assets/images/product_walnut_lamp_1796799962160.jpg',
            featuredOnStorefront: true,
            createdAt: '1405-08-10',
        },
        {
            id: 'prod_202',
            storeId: 'store_noandish',
            sku: 'NOA-LED-202',
            title: 'دفتر حسابداری چرم دست‌دوز و خودنویس برنجی',
            category: 'نوشت‌افزار لوکس',
            price: 2350000,
            stock: 19,
            imageUrl: '/src/assets/images/product_leather_ledger_1796799962806.jpg',
            featuredOnStorefront: true,
            createdAt: '1405-08-12',
        },
        {
            id: 'prod_301',
            storeId: 'store_ava',
            sku: 'AVA-PEN-301',
            title: 'ست خودکار مهندسی آوا (تعلیق‌شده)',
            category: 'نوشت‌افزار',
            price: 790000,
            stock: 25,
            imageUrl: '/src/assets/images/product_leather_ledger_1796799962806.jpg',
            featuredOnStorefront: false,
            createdAt: '1405-08-14',
        },
    ];

    for (const item of seedFeaturedProducts) {
        products.set(item.id, item);
    }

    // Seed 47 additional catalog items for store_noandish so it starts at 49 / 50 (Free Plan limit demo)
    for (let i = 3; i <= 49; i++) {
        const id = `prod_2${String(i).padStart(2, '0')}`;
        products.set(id, {
            id,
            storeId: 'store_noandish',
            sku: `NOA-CAT-${String(i).padStart(3, '0')}`,
            title: `قطعه چوبی و برنجی سری ${i}`,
            category: i % 2 === 0 ? 'روشنایی معماری' : 'نوشت‌افزار لوکس',
            price: 650000 + i * 25000,
            stock: 5 + (i % 12),
            imageUrl:
                i % 2 === 0
                    ? '/src/assets/images/product_walnut_lamp_1796799962160.jpg'
                    : '/src/assets/images/product_leather_ledger_1796799962806.jpg',
            featuredOnStorefront: false,
            createdAt: '1405-08-15',
        });
    }

    const invoices = new Map([
        [
            'inv_1405_1001',
            {
                id: 'inv_1405_1001',
                invoiceNumber: 'INV-1405-1001',
                storeId: 'store_sofalino',
                storeName: 'کارگاه سفال و سرامیک سفالینه',
                customerName: 'نیلوفر فرهادی',
                customerPhone: '09123456789',
                customerAddress: 'تهران، خیابان فرشته، پلاک ۱۲',
                items: [
                    {
                        productId: 'prod_101',
                        title: 'گلدان سرامیکی دست‌ساز لعاب مات',
                        sku: 'SOF-CER-101',
                        quantity: 2,
                        unitPrice: 1850000,
                        lineTotal: 3700000,
                    },
                ],
                subtotal: 3700000,
                vatAmount: 333000,
                totalAmount: 4033000,
                status: 'paid',
                issuedAt: '1405-09-10',
                settledAt: '1405-09-10',
            },
        ],
        [
            'inv_1405_1002',
            {
                id: 'inv_1405_1002',
                invoiceNumber: 'INV-1405-1002',
                storeId: 'store_noandish',
                storeName: 'استودیو چوب و نور نواندیش',
                customerName: 'پویا شریفی',
                customerPhone: '09129876543',
                customerAddress: 'اصفهان، خیابان نظر شرقی، واحد ۴',
                items: [
                    {
                        productId: 'prod_201',
                        title: 'چراغ رومیزی چوب گردو و برنج',
                        sku: 'NOA-LMP-201',
                        quantity: 1,
                        unitPrice: 6450000,
                        lineTotal: 6450000,
                    },
                ],
                subtotal: 6450000,
                vatAmount: 580500,
                totalAmount: 7030500,
                status: 'pending',
                issuedAt: '1405-09-16',
                settledAt: null,
            },
        ],
    ]);

    let productSeq = 400;
    let invoiceSeq = 1003;

    function getStoreOrThrow(storeId) {
        const store = stores.get(storeId);
        if (!store) {
            throw new AppError(404, 'STORE_NOT_FOUND', 'فروشگاه مورد نظر یافت نشد.');
        }
        return store;
    }

    function assertStoreNotSuspended(storeId) {
        const store = getStoreOrThrow(storeId);
        if (store.status === 'suspended') {
            throw new AppError(
                403,
                'STORE_SUSPENDED',
                `فروشگاه «${store.name}» در وضعیت تعلیق قرار دارد و دسترسی به مسیرهای فروشنده مسدود است (403 Forbidden).`
            );
        }
        return store;
    }

    function countProductsByStore(storeId) {
        let count = 0;
        for (const product of products.values()) {
            if (product.storeId === storeId) {
                count += 1;
            }
        }
        return count;
    }

    function formatTodayJalaliLike() {
        return '1405-09-18';
    }

    return {
        // Storefront (Customer)
        getStorefrontCatalog({ search = '', category = 'all', storeId = 'all' } = {}) {
            const activeStores = Array.from(stores.values()).filter((s) => s.status === 'active');
            const activeStoreIds = new Set(activeStores.map((s) => s.id));
            const normalizedSearch = String(search || '').trim().toLowerCase();

            const visibleProducts = Array.from(products.values())
                .filter((p) => activeStoreIds.has(p.storeId))
                .filter((p) => p.featuredOnStorefront || p.id.startsWith('prod_4'))
                .filter((p) => (storeId === 'all' ? true : p.storeId === storeId))
                .filter((p) => (category === 'all' ? true : p.category === category))
                .filter((p) => {
                    if (!normalizedSearch) return true;
                    const storeName = stores.get(p.storeId)?.name || '';
                    return (
                        p.title.toLowerCase().includes(normalizedSearch) ||
                        p.sku.toLowerCase().includes(normalizedSearch) ||
                        p.category.toLowerCase().includes(normalizedSearch) ||
                        storeName.toLowerCase().includes(normalizedSearch)
                    );
                })
                .map((p) => ({
                    ...p,
                    storeName: stores.get(p.storeId)?.name || '',
                }));

            const categories = Array.from(
                new Set(
                    Array.from(products.values())
                        .filter((p) => activeStoreIds.has(p.storeId) && (p.featuredOnStorefront || p.id.startsWith('prod_4')))
                        .map((p) => p.category)
                )
            );

            return {
                stores: activeStores.map((s) => ({
                    id: s.id,
                    name: s.name,
                    category: s.category,
                    plan: s.plan,
                })),
                categories,
                products: visibleProducts,
            };
        },

        placeCustomerOrder({ customerName, customerPhone, customerAddress, items }) {
            const cleanName = String(customerName || '').trim();
            const cleanPhone = String(customerPhone || '').trim();
            const cleanAddress = String(customerAddress || '').trim();

            if (!cleanName || !cleanPhone || !cleanAddress) {
                throw new AppError(400, 'INVALID_CUSTOMER_DATA', 'نام، شماره تماس و آدرس خریدار الزامی است.');
            }
            if (!Array.isArray(items) || items.length === 0) {
                throw new AppError(400, 'EMPTY_CART', 'سبد خرید خالی است.');
            }

            // Group line items by storeId to generate per-tenant isolated accounting invoices
            const groupedByStore = new Map();

            for (const entry of items) {
                const qty = Number(entry?.quantity);
                const product = products.get(entry?.productId);

                if (!product) {
                    throw new AppError(404, 'PRODUCT_NOT_FOUND', 'یک یا چند کالای انتخاب‌شده در سیستم موجود نیست.');
                }
                const store = stores.get(product.storeId);
                if (!store || store.status === 'suspended') {
                    throw new AppError(403, 'STORE_UNAVAILABLE', `فروشگاه «${store?.name || ''}» در حال حاضر فعال نیست.`);
                }
                if (!Number.isInteger(qty) || qty <= 0) {
                    throw new AppError(400, 'INVALID_QUANTITY', `تعداد سفارش برای «${product.title}» معتبر نیست.`);
                }
                if (product.stock < qty) {
                    throw new AppError(
                        422,
                        'INSUFFICIENT_STOCK',
                        `موجودی «${product.title}» کافی نیست (موجودی فعلی: ${product.stock}).`
                    );
                }

                if (!groupedByStore.has(product.storeId)) {
                    groupedByStore.set(product.storeId, []);
                }
                groupedByStore.get(product.storeId).push({ product, quantity: qty });
            }

            const createdInvoices = [];
            for (const [storeId, storeItems] of groupedByStore.entries()) {
                const store = stores.get(storeId);
                let subtotal = 0;
                const invoiceLines = storeItems.map(({ product, quantity }) => {
                    product.stock -= quantity;
                    const lineTotal = product.price * quantity;
                    subtotal += lineTotal;
                    return {
                        productId: product.id,
                        title: product.title,
                        sku: product.sku,
                        quantity,
                        unitPrice: product.price,
                        lineTotal,
                    };
                });

                const vatAmount = Math.round(subtotal * VAT_RATE);
                const totalAmount = subtotal + vatAmount;
                const invNum = `INV-1405-${invoiceSeq++}`;
                const id = `inv_${invNum.toLowerCase().replaceAll('-', '_')}`;

                const invoice = {
                    id,
                    invoiceNumber: invNum,
                    storeId,
                    storeName: store.name,
                    customerName: cleanName,
                    customerPhone: cleanPhone,
                    customerAddress: cleanAddress,
                    items: invoiceLines,
                    subtotal,
                    vatAmount,
                    totalAmount,
                    status: 'paid',
                    issuedAt: formatTodayJalaliLike(),
                    settledAt: formatTodayJalaliLike(),
                };
                invoices.set(id, invoice);
                createdInvoices.push(invoice);
            }

            return createdInvoices;
        },

        listAllCustomerInvoices() {
            return Array.from(invoices.values()).reverse();
        },

        // Seller / Accountant (Tenant-isolated + Service-layer limit + 403 suspension guard)
        getSellerWorkspace(storeId) {
            const store = assertStoreNotSuspended(storeId);
            const storeProducts = Array.from(products.values())
                .filter((p) => p.storeId === storeId)
                .reverse();
            const storeInvoices = Array.from(invoices.values())
                .filter((inv) => inv.storeId === storeId)
                .reverse();

            const totalRevenue = storeInvoices.reduce((sum, inv) => sum + inv.totalAmount, 0);
            const paidRevenue = storeInvoices
                .filter((inv) => inv.status === 'paid')
                .reduce((sum, inv) => sum + inv.totalAmount, 0);
            const pendingRevenue = storeInvoices
                .filter((inv) => inv.status === 'pending')
                .reduce((sum, inv) => sum + inv.totalAmount, 0);
            const totalVat = storeInvoices.reduce((sum, inv) => sum + inv.vatAmount, 0);

            const customerMap = new Map();
            for (const inv of storeInvoices) {
                const key = inv.customerPhone;
                const existing = customerMap.get(key) || {
                    name: inv.customerName,
                    phone: inv.customerPhone,
                    invoiceCount: 0,
                    totalSpent: 0,
                };
                existing.invoiceCount += 1;
                existing.totalSpent += inv.totalAmount;
                customerMap.set(key, existing);
            }

            return {
                store: {
                    ...store,
                    productCount: storeProducts.length,
                    productLimit: store.plan === 'free' ? FREE_PLAN_PRODUCT_LIMIT : null,
                },
                ledger: {
                    totalRevenue,
                    paidRevenue,
                    pendingRevenue,
                    totalVat,
                    invoiceCount: storeInvoices.length,
                },
                products: storeProducts,
                invoices: storeInvoices,
                customers: Array.from(customerMap.values()),
            };
        },

        createSellerProduct(storeId, payload) {
            const store = assertStoreNotSuspended(storeId);

            // CRITICAL BUSINESS RULE (Service-layer enforcement, NOT UI):
            // Free plan stores cannot exceed 50 products.
            const currentCount = countProductsByStore(storeId);
            if (store.plan === 'free' && currentCount >= FREE_PLAN_PRODUCT_LIMIT) {
                throw new AppError(
                    422,
                    'FREE_PLAN_PRODUCT_LIMIT_REACHED',
                    `سقف مجاز پلن رایگان (${FREE_PLAN_PRODUCT_LIMIT} کالا) برای این فروشگاه تکمیل شده است. برای ثبت کالای جدید، پلن فروشگاه را به حرفه‌ای (Pro) ارتقا دهید.`,
                    { currentCount, limit: FREE_PLAN_PRODUCT_LIMIT }
                );
            }

            const title = String(payload?.title || '').trim();
            const category = String(payload?.category || '').trim() || 'عمومی';
            const sku = String(payload?.sku || '').trim() || `SKU-${storeId.slice(6, 9).toUpperCase()}-${productSeq}`;
            const price = Number(payload?.price);
            const stock = Number(payload?.stock);

            if (!title || title.length < 2) {
                throw new AppError(400, 'INVALID_PRODUCT_TITLE', 'عنوان کالا باید حداقل ۲ کاراکتر باشد.');
            }
            if (!Number.isFinite(price) || price <= 0) {
                throw new AppError(400, 'INVALID_PRODUCT_PRICE', 'قیمت کالا باید عددی بزرگ‌تر از صفر باشد.');
            }
            if (!Number.isInteger(stock) || stock < 0) {
                throw new AppError(400, 'INVALID_PRODUCT_STOCK', 'موجودی کالا باید عدد صحیح نامنفی باشد.');
            }

            const id = `prod_${productSeq++}`;
            const newProduct = {
                id,
                storeId,
                sku,
                title,
                category,
                price: Math.round(price),
                stock,
                imageUrl: '/src/assets/images/product_ceramic_vase_1796799961395.jpg',
                featuredOnStorefront: true,
                createdAt: formatTodayJalaliLike(),
            };

            products.set(id, newProduct);
            return newProduct;
        },

        deleteSellerProduct(storeId, productId) {
            assertStoreNotSuspended(storeId);
            const product = products.get(productId);
            // Tenant Isolation: only allow deletion if product belongs to the requesting store
            if (!product || product.storeId !== storeId) {
                throw new AppError(404, 'PRODUCT_NOT_FOUND', 'کالا در محدوده فروشگاه شما یافت نشد.');
            }
            products.delete(productId);
            return { deleted: true, id: productId };
        },

        settleSellerInvoice(storeId, invoiceId) {
            assertStoreNotSuspended(storeId);
            const invoice = invoices.get(invoiceId);
            // Tenant Isolation: strictly scoped to store_id
            if (!invoice || invoice.storeId !== storeId) {
                throw new AppError(404, 'INVOICE_NOT_FOUND', 'فاکتور در محدوده فروشگاه شما یافت نشد.');
            }
            invoice.status = 'paid';
            invoice.settledAt = formatTodayJalaliLike();
            return invoice;
        },

        // Admin (Platform)
        getAdminOverview() {
            const allStores = Array.from(stores.values()).map((store) => {
                const productCount = countProductsByStore(store.id);
                const storeInvoices = Array.from(invoices.values()).filter((inv) => inv.storeId === store.id);
                const revenue = storeInvoices.reduce((sum, inv) => sum + inv.totalAmount, 0);
                return {
                    ...store,
                    productCount,
                    productLimit: store.plan === 'free' ? FREE_PLAN_PRODUCT_LIMIT : null,
                    invoiceCount: storeInvoices.length,
                    revenue,
                };
            });

            const totalGmv = allStores.reduce((sum, s) => sum + s.revenue, 0);
            const activeCount = allStores.filter((s) => s.status === 'active').length;
            const suspendedCount = allStores.filter((s) => s.status === 'suspended').length;
            const nearFreeCapCount = allStores.filter(
                (s) => s.plan === 'free' && s.productCount >= FREE_PLAN_PRODUCT_LIMIT - 2
            ).length;

            return {
                metrics: {
                    totalStores: allStores.length,
                    activeStores: activeCount,
                    suspendedStores: suspendedCount,
                    totalGmv,
                    nearFreeCapCount,
                },
                stores: allStores,
            };
        },

        updateStorePlan(storeId, plan) {
            if (plan !== 'free' && plan !== 'pro') {
                throw new AppError(400, 'INVALID_PLAN', 'پلن باید free یا pro باشد.');
            }
            const store = getStoreOrThrow(storeId);
            store.plan = plan;
            return store;
        },

        updateStoreStatus(storeId, status) {
            if (status !== 'active' && status !== 'suspended') {
                throw new AppError(400, 'INVALID_STATUS', 'وضعیت باید active یا suspended باشد.');
            }
            const store = getStoreOrThrow(storeId);
            store.status = status;
            return store;
        },
    };
}

export const tarazService = createTarazService();
