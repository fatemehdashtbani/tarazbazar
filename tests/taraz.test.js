import test from 'node:test';
import assert from 'node:assert/strict';
import http from 'node:http';
import { createApp } from '../server.js';
import { createTarazService } from '../src/services/tarazStore.js';

async function withServer(run) {
    const service = createTarazService();
    const app = createApp(service);
    const server = http.createServer(app);
    await new Promise((resolve) => server.listen(0, '127.0.0.1', resolve));
    const address = server.address();
    const baseUrl = `http://127.0.0.1:${address.port}`;
    try {
        await run(baseUrl);
    } finally {
        await new Promise((resolve) => server.close(resolve));
    }
}

test('Tenant isolation: seller cannot delete or settle another store resource', async () => {
    await withServer(async (baseUrl) => {
        const res = await fetch(`${baseUrl}/api/seller/products/prod_101`, {
            method: 'DELETE',
            headers: { 'X-Store-Id': 'store_noandish' },
        });
        assert.equal(res.status, 404);

        const invRes = await fetch(`${baseUrl}/api/seller/invoices/inv_1405_1001/settle`, {
            method: 'PATCH',
            headers: { 'X-Store-Id': 'store_noandish' },
        });
        assert.equal(invRes.status, 404);
    });
});

test('Freemium limit: free store allows 50th product and blocks 51st with 422 in service layer', async () => {
    await withServer(async (baseUrl) => {
        // store_noandish starts at 49 products
        const res50 = await fetch(`${baseUrl}/api/seller/products`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Store-Id': 'store_noandish',
            },
            body: JSON.stringify({
                title: 'کالای پنجاهم نواندیش',
                category: 'روشنایی معماری',
                price: 1200000,
                stock: 5,
            }),
        });
        assert.equal(res50.status, 201);

        const res51 = await fetch(`${baseUrl}/api/seller/products`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Store-Id': 'store_noandish',
            },
            body: JSON.stringify({
                title: 'کالای پنجاه‌ویکم (باید مسدود شود)',
                category: 'روشنایی معماری',
                price: 1200000,
                stock: 5,
            }),
        });
        assert.equal(res51.status, 422);
        const body = await res51.json();
        assert.equal(body.error, 'FREE_PLAN_PRODUCT_LIMIT_REACHED');
    });
});

test('Suspension guard: suspended store returns 403 Forbidden on all seller routes', async () => {
    await withServer(async (baseUrl) => {
        const getRes = await fetch(`${baseUrl}/api/seller/workspace`, {
            headers: { 'X-Store-Id': 'store_ava' },
        });
        assert.equal(getRes.status, 403);

        const postRes = await fetch(`${baseUrl}/api/seller/products`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Store-Id': 'store_ava',
            },
            body: JSON.stringify({ title: 'تست', price: 1000, stock: 1 }),
        });
        assert.equal(postRes.status, 403);
    });
});

test('Customer checkout decrements stock and issues tenant-scoped VAT accounting invoice', async () => {
    await withServer(async (baseUrl) => {
        const orderRes = await fetch(`${baseUrl}/api/orders`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                customerName: 'علیرضا کریمی',
                customerPhone: '09121112233',
                customerAddress: 'تهران، خیابان ولیعصر',
                items: [{ productId: 'prod_101', quantity: 2 }],
            }),
        });
        assert.equal(orderRes.status, 201);
        const data = await orderRes.json();
        assert.equal(data.invoices.length, 1);
        assert.equal(data.invoices[0].subtotal, 3700000);
        assert.equal(data.invoices[0].vatAmount, 333000);
        assert.equal(data.invoices[0].totalAmount, 4033000);
    });
});
