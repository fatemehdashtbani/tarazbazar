# متا و Open Graph — صفحه‌های عمومی

## هدف

- دیده شدن درست لینک سایت در گوگل، تلگرام و شبکه‌های اجتماعی.
- هر صفحه عمومی توضیح کوتاه و عنوان خودش را داشته باشد.

## دامنه

- قالب مشترک صفحه‌های عمومی `layouts/home.blade.php` در `<head>` این برچسب‌ها را می‌سازد:
  - `meta name="description"` — توضیح کوتاه صفحه؛ پیش‌فرض صفحه اصلی.
  - `link rel="canonical"` — نشانی کامل صفحه جاری (`url()->current()`).
  - `og:type` = `website`، `og:site_name` = «تراز بازار»، `og:locale` = `fa_IR`.
  - `og:title` = «<عنوان صفحه> — تراز بازار».
  - `og:description` — توضیح کوتاه صفحه.
  - `og:url` — نشانی کامل صفحه.
  - `og:image` و `og:image:alt` — عکس پیش‌نمایش.
  - `twitter:card` = `summary_large_image` و `twitter:title`، `twitter:description`، `twitter:image`.
- عنوان صفحه در `<title>` هم از همین مقدار ساخته می‌شود، پس عنوان و `og:title` یکسان‌اند.
- هر صفحه عمومی با `@section('meta_description', '...')` توضیح خودش را می‌دهد:
  - `/` صفحه اصلی، `/about`، `/features`، `/plans`، `/faq`، `/support`، `/testimonials`.
- اگر صفحه‌ای توضیح ندهد، توضیح پیش‌فرض صفحه اصلی استفاده می‌شود.
- عکس پیش‌نمایش از `public/images/carousel/mobile/storefront.jpg` می‌آید. هر صفحه می‌تواند با `@section('og_image', '...')` عکس دیگری بدهد.
- صفحه‌های فروشگاه (`layouts/shop`) و پنل فروشنده بیرون از این دامنه‌اند.

## معیار پذیرش

- صفحه اصلی `meta description`، `og:title`، `og:description`، `og:url`، `og:image` و `twitter:card` داشته باشد.
- هر صفحه عمومی عنوان و توضیح خودش را در `<title>`، `meta description` و `og:*` نشان دهد.
- `og:url` و `canonical` با نشانی همان صفحه یکی باشند.
- عکس `og:image` با نشانی کامل (`http` یا `https`) بیاید.
