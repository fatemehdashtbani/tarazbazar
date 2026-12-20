<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Pro Plan
    |--------------------------------------------------------------------------
    |
    | Suggested values from SRS section 4.15. The price is stored in rials.
    | Views show prices in toman, so the value is divided by 10.
    |
    */

    'pro' => [
        'annual_price_rial' => 79_000_000,
    ],

    /*
    |--------------------------------------------------------------------------
    | Plan Limits
    |--------------------------------------------------------------------------
    |
    | Maximum number of records a store can create on each plan. A null value
    | means unlimited. A limit of 0 means the feature is not available on the
    | plan (for example, adding members on the free plan).
    |
    */

    'limits' => [
        'free' => [
            'products' => 50,
            'invoices' => 50,
            'categories' => 10,
            'customers' => 100,
            'members' => 0,
        ],
        'pro' => [
            'products' => null,
            'invoices' => null,
            'categories' => null,
            'customers' => null,
            'members' => null,
        ],
    ],

];
