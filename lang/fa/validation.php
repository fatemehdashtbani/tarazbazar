<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines (Persian)
    |--------------------------------------------------------------------------
    |
    | These lines are used by the validator for every form in the platform.
    | The :attribute placeholder is replaced with the Persian field name
    | from the "attributes" array below.
    |
    */

    'accepted' => ':attribute باید پذیرفته شود.',
    'accepted_if' => 'وقتی :other برابر :value است، :attribute باید پذیرفته شود.',
    'active_url' => ':attribute یک آدرس معتبر نیست.',
    'after' => ':attribute باید تاریخی بعد از :date باشد.',
    'after_or_equal' => ':attribute باید تاریخی بعد از :date یا برابر آن باشد.',
    'alpha' => ':attribute باید فقط شامل حروف باشد.',
    'alpha_dash' => ':attribute باید فقط شامل حروف، عدد، خط تیره و زیرخط باشد.',
    'alpha_numeric' => ':attribute باید فقط شامل حروف و عدد باشد.',
    'array' => ':attribute باید یک فهرست باشد.',
    'ascii' => ':attribute باید فقط شامل نویسه‌های انگلیسی باشد.',
    'before' => ':attribute باید تاریخی قبل از :date باشد.',
    'before_or_equal' => ':attribute باید تاریخی قبل از :date یا برابر آن باشد.',
    'between' => [
        'array' => ':attribute باید بین :min و :max مورد داشته باشد.',
        'file' => 'حجم :attribute باید بین :min و :max کیلوبایت باشد.',
        'numeric' => ':attribute باید بین :min و :max باشد.',
        'string' => ':attribute باید بین :min و :max نویسه باشد.',
    ],
    'boolean' => ':attribute باید درست یا نادرست باشد.',
    'confirmed' => 'تکرار :attribute یکسان نیست.',
    'current_password' => 'رمز عبور درست نیست.',
    'date' => ':attribute یک تاریخ معتبر نیست.',
    'date_equals' => ':attribute باید برابر تاریخ :date باشد.',
    'date_format' => ':attribute با قالب :format همخوانی ندارد.',
    'decimal' => ':attribute باید :decimal رقم اعشار داشته باشد.',
    'declined' => ':attribute باید رد شود.',
    'different' => ':attribute و :other باید متفاوت باشند.',
    'digits' => ':attribute باید :digits رقم باشد.',
    'digits_between' => ':attribute باید بین :min و :max رقم باشد.',
    'distinct' => ':attribute تکراری است.',
    'email' => ':attribute معتبر نیست.',
    'ends_with' => ':attribute باید با یکی از این مقدارها تمام شود: :values.',
    'enum' => ':attribute انتخاب‌شده معتبر نیست.',
    'exists' => ':attribute انتخاب‌شده معتبر نیست.',
    'file' => ':attribute باید یک فایل باشد.',
    'filled' => ':attribute باید مقدار داشته باشد.',
    'gt' => [
        'array' => ':attribute باید بیشتر از :value مورد داشته باشد.',
        'file' => 'حجم :attribute باید بیشتر از :value کیلوبایت باشد.',
        'numeric' => ':attribute باید بیشتر از :value باشد.',
        'string' => ':attribute باید بیشتر از :value نویسه باشد.',
    ],
    'gte' => [
        'array' => ':attribute باید :value مورد یا بیشتر داشته باشد.',
        'file' => 'حجم :attribute باید :value کیلوبایت یا بیشتر باشد.',
        'numeric' => ':attribute باید :value یا بیشتر باشد.',
        'string' => ':attribute باید :value نویسه یا بیشتر باشد.',
    ],
    'image' => ':attribute باید تصویر باشد.',
    'in' => ':attribute انتخاب‌شده معتبر نیست.',
    'in_array' => ':attribute باید در :other وجود داشته باشد.',
    'integer' => ':attribute باید عدد صحیح باشد.',
    'ip' => ':attribute باید یک IP معتبر باشد.',
    'json' => ':attribute باید یک JSON معتبر باشد.',
    'lowercase' => ':attribute باید با حروف کوچک نوشته شود.',
    'lt' => [
        'array' => ':attribute باید کمتر از :value مورد داشته باشد.',
        'file' => 'حجم :attribute باید کمتر از :value کیلوبایت باشد.',
        'numeric' => ':attribute باید کمتر از :value باشد.',
        'string' => ':attribute باید کمتر از :value نویسه باشد.',
    ],
    'lte' => [
        'array' => ':attribute نباید بیشتر از :value مورد داشته باشد.',
        'file' => 'حجم :attribute نباید بیشتر از :value کیلوبایت باشد.',
        'numeric' => ':attribute نباید بیشتر از :value باشد.',
        'string' => ':attribute نباید بیشتر از :value نویسه باشد.',
    ],
    'max' => [
        'array' => ':attribute نباید بیشتر از :max مورد داشته باشد.',
        'file' => 'حجم :attribute نباید بیشتر از :max کیلوبایت باشد.',
        'numeric' => ':attribute نباید بیشتر از :max باشد.',
        'string' => ':attribute نباید بیشتر از :max نویسه باشد.',
    ],
    'mimes' => ':attribute باید فایلی از این نوع‌ها باشد: :values.',
    'mimetypes' => ':attribute باید فایلی از این نوع‌ها باشد: :values.',
    'min' => [
        'array' => ':attribute باید حداقل :min مورد داشته باشد.',
        'file' => 'حجم :attribute باید حداقل :min کیلوبایت باشد.',
        'numeric' => ':attribute باید حداقل :min باشد.',
        'string' => ':attribute باید حداقل :min نویسه باشد.',
    ],
    'not_in' => ':attribute انتخاب‌شده معتبر نیست.',
    'not_regex' => 'قالب :attribute معتبر نیست.',
    'numeric' => ':attribute باید عدد باشد.',
    'password' => [
        'letters' => 'رمز عبور باید حداقل یک حرف داشته باشد.',
        'mixed' => 'رمز عبور باید حداقل یک حرف بزرگ و یک حرف کوچک داشته باشد.',
        'numbers' => 'رمز عبور باید حداقل یک عدد داشته باشد.',
        'symbols' => 'رمز عبور باید حداقل یک نویسه ویژه داشته باشد.',
        'uncompromised' => 'این رمز عبور در یک نشت اطلاعاتی دیده شده است. رمز دیگری انتخاب کنید.',
    ],
    'present' => ':attribute باید وجود داشته باشد.',
    'prohibited' => 'وارد کردن :attribute مجاز نیست.',
    'regex' => 'قالب :attribute معتبر نیست.',
    'required' => ':attribute را وارد کنید.',
    'required_if' => 'وقتی :other برابر :value است، :attribute الزامی است.',
    'required_unless' => 'وقتی :other برابر :value نیست، :attribute الزامی است.',
    'required_with' => 'وقتی :values وارد شده است، :attribute الزامی است.',
    'required_with_all' => 'وقتی :values وارد شده است، :attribute الزامی است.',
    'required_without' => 'وقتی :values وارد نشده است، :attribute الزامی است.',
    'required_without_all' => 'وقتی هیچ‌کدام از :values وارد نشده است، :attribute الزامی است.',
    'same' => ':attribute و :other باید یکسان باشند.',
    'size' => [
        'array' => ':attribute باید :size مورد داشته باشد.',
        'file' => 'حجم :attribute باید :size کیلوبایت باشد.',
        'numeric' => ':attribute باید برابر :size باشد.',
        'string' => ':attribute باید :size نویسه باشد.',
    ],
    'starts_with' => ':attribute باید با یکی از این مقدارها شروع شود: :values.',
    'string' => ':attribute باید متن باشد.',
    'unique' => 'این :attribute قبلا ثبت شده است.',
    'uploaded' => 'بارگذاری :attribute ناموفق بود.',
    'uppercase' => ':attribute باید با حروف بزرگ نوشته شود.',
    'url' => ':attribute باید یک آدرس معتبر باشد.',
    'uuid' => ':attribute باید یک UUID معتبر باشد.',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    */

    'custom' => [],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    */

    'attributes' => [
        'name' => 'نام',
        'email' => 'ایمیل',
        'password' => 'رمز عبور',
        'password_confirmation' => 'تکرار رمز عبور',
        'store_name' => 'نام فروشگاه',
        'title' => 'عنوان',
        'price' => 'قیمت',
        'stock' => 'موجودی',
        'image' => 'تصویر محصول',
        'type' => 'نوع',
        'status' => 'وضعیت',
        'plan' => 'پلن',
        'items' => 'اقلام',
        'items.*.product_id' => 'کالا',
        'items.*.quantity' => 'تعداد',
        'items.*.unit_price' => 'قیمت واحد',
        'product_id' => 'کالا',
        'quantity' => 'تعداد',
        'unit_price' => 'قیمت واحد',
        'is_published' => 'وضعیت انتشار',
        'phone' => 'شماره تماس',
        'cart' => 'سبد خرید',
    ],

];
