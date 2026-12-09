<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>ورود — تاراز بازار</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Vazirmatn', Tahoma, ui-sans-serif, system-ui, sans-serif; }
    </style>
</head>
<body>
    <main>
        <h1>ورود به تاراز بازار</h1>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <p>
                <label for="email">ایمیل</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus>
            </p>

            @error('email')
                <p role="alert">{{ $message }}</p>
            @enderror

            <p>
                <label for="password">رمز عبور</label>
                <input id="password" name="password" type="password" required>
            </p>

            @error('password')
                <p role="alert">{{ $message }}</p>
            @enderror

            <p>
                <label for="remember">
                    <input id="remember" name="remember" type="checkbox" value="1">
                    مرا به خاطر بسپار
                </label>
            </p>

            <button type="submit">ورود</button>
        </form>

        <p>
            حساب کاربری ندارید؟
            <a href="{{ route('register') }}">ثبت‌نام کنید</a>
        </p>
    </main>
</body>
</html>
