# Software Requirements Specification (SRS) - Taraz Bazaar

## 1. Introduction
- **Project Name:** ترازبازار (Taraz Bazaar)
- **Slogan:** فروش و حسابداری، یکجا و حساب‌شده
- **Objective:** A SaaS platform that allows businesses to manage their e-commerce storefront AND their accounting/inventory in one place.

## 2. Roles and Features

### A) Platform Admin (مدیر کل سایت)
- **Dashboard:** View total stores, active subscriptions, and total revenue of the platform.
- **Store Management:** View list of all registered stores. Can view details, suspend (block), or delete a store.
- **Subscription Management:** Manage Free vs Pro plans.

### B) Seller / Accountant (فروشنده و حسابدار)
- **Store Profile:** Manage store name, logo, and public info.
- **Product Management (Freemium Logic):**
  - **Free Plan:** Can add a maximum of **50 products**. 
  - **Pro Plan:** Unlimited products.
  - If limit is reached, show an "Upgrade to Pro" prompt and block creation on the backend.
- **Accounting Module:**
  - **Inventory:** Track stock levels.
  - **Invoices:** Create Purchase (خرید) and Sales (فروش) invoices.
  - **Financials:** Record receipts (دریافت) and expenses (هزینه).

### C) Customer (خریدار)
- **Storefront:** Browse the store's public page.
- **Product Page:** View details, price, and stock status.
- **Cart & Checkout:** Add to cart and place an order.

## 3. Business Rules & Invariants
- **BR-001 (Plan Limit):** A store with `plan = free` cannot create more than 50 products. The server must reject the 51st product creation.
- **BR-002 (Suspension):** If `store.status = suspended`, all seller routes must return 403.
- **BR-003 (Stock):** You cannot sell more products than the available stock.
- **BR-004 (Tenant Isolation):** Store A cannot see Store B's invoices or products.
