import express from 'express';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { AppError, tarazService } from './src/services/tarazStore.js';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

export function createApp(service = tarazService) {
    const app = express();

    app.set('view engine', 'ejs');
    app.set('views', path.join(__dirname, 'views'));

    app.use(express.json());
    app.use(express.urlencoded({ extended: true }));
    app.use('/src/assets/images', express.static(path.join(__dirname, 'src/assets/images')));
    app.use(express.static(path.join(__dirname, 'public')));

    app.get('/up', (_req, res) => {
        res.status(200).json({ status: 'ok' });
    });

    app.get('/', (_req, res) => {
        res.render('index', {
            appName: process.env.APP_NAME && process.env.APP_NAME !== 'Laravel' ? process.env.APP_NAME : 'تراز بازار',
        });
    });

    // Customer Storefront APIs
    app.get('/api/storefront', (req, res, next) => {
        try {
            const data = service.getStorefrontCatalog({
                search: req.query.search,
                category: req.query.category,
                storeId: req.query.storeId,
            });
            res.json(data);
        } catch (err) {
            next(err);
        }
    });

    app.post('/api/orders', (req, res, next) => {
        try {
            const invoices = service.placeCustomerOrder(req.body || {});
            res.status(201).json({ invoices });
        } catch (err) {
            next(err);
        }
    });

    app.get('/api/invoices', (_req, res, next) => {
        try {
            res.json({ invoices: service.listAllCustomerInvoices() });
        } catch (err) {
            next(err);
        }
    });

    // Seller / Accountant APIs (Tenant-scoped via X-Store-Id)
    function resolveStoreId(req) {
        const storeId = String(req.get('x-store-id') || req.query.storeId || '').trim();
        if (!storeId) {
            throw new AppError(400, 'MISSING_STORE_ID', 'شناسه فروشگاه (X-Store-Id) ارسال نشده است.');
        }
        return storeId;
    }

    app.get('/api/seller/workspace', (req, res, next) => {
        try {
            const storeId = resolveStoreId(req);
            res.json(service.getSellerWorkspace(storeId));
        } catch (err) {
            next(err);
        }
    });

    app.post('/api/seller/products', (req, res, next) => {
        try {
            const storeId = resolveStoreId(req);
            const product = service.createSellerProduct(storeId, req.body || {});
            res.status(201).json({ product });
        } catch (err) {
            next(err);
        }
    });

    app.delete('/api/seller/products/:productId', (req, res, next) => {
        try {
            const storeId = resolveStoreId(req);
            res.json(service.deleteSellerProduct(storeId, req.params.productId));
        } catch (err) {
            next(err);
        }
    });

    app.patch('/api/seller/invoices/:invoiceId/settle', (req, res, next) => {
        try {
            const storeId = resolveStoreId(req);
            const invoice = service.settleSellerInvoice(storeId, req.params.invoiceId);
            res.json({ invoice });
        } catch (err) {
            next(err);
        }
    });

    // Admin Platform APIs
    app.get('/api/admin/overview', (_req, res, next) => {
        try {
            res.json(service.getAdminOverview());
        } catch (err) {
            next(err);
        }
    });

    app.patch('/api/admin/stores/:storeId/plan', (req, res, next) => {
        try {
            const store = service.updateStorePlan(req.params.storeId, req.body?.plan);
            res.json({ store });
        } catch (err) {
            next(err);
        }
    });

    app.patch('/api/admin/stores/:storeId/status', (req, res, next) => {
        try {
            const store = service.updateStoreStatus(req.params.storeId, req.body?.status);
            res.json({ store });
        } catch (err) {
            next(err);
        }
    });

    app.use('/api', (_req, res) => {
        res.status(404).json({ error: 'NOT_FOUND', message: 'مسیر درخواستی یافت نشد.' });
    });

    app.use((err, _req, res, _next) => {
        if (err instanceof AppError) {
            return res.status(err.statusCode).json({
                error: err.code,
                message: err.message,
                details: err.details,
            });
        }
        console.error('[Taraz Bazaar Server Error]', err);
        return res.status(500).json({
            error: 'INTERNAL_SERVER_ERROR',
            message: 'خطای داخلی سرور رخ داد.',
        });
    });

    return app;
}

const isDirectRun = process.argv[1] && path.resolve(process.argv[1]) === __filename;
if (isDirectRun) {
    const PORT = Number(process.env.PORT) || 3000;
    const HOST = '0.0.0.0';
    const app = createApp();
    app.listen(PORT, HOST, () => {
        console.log(`Taraz Bazaar listening on http://${HOST}:${PORT}`);
    });
}
