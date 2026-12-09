# Session Order History — Plan

1. `CheckoutController@store` pushes the created invoice id onto `session('orders')` after the cart is cleared.
2. `OrderHistoryController@index` casts the session ids to integers, scopes the query to the bound store, and renders the newest first.
3. `resources/views/shop/orders.blade.php` shows the invoice number, date, total, and status, with a Persian empty state.
4. `layouts/shop` links to the history page from the header.
5. Tests cover session capture after checkout, rendered rows, cross-store filtering, the empty state, and the suspended-store 404.
