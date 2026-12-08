<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Login — Taraz Bazaar</title>
</head>
<body>
    <main>
        <h1>Login to Taraz Bazaar</h1>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <p>
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus>
            </p>

            @error('email')
                <p role="alert">{{ $message }}</p>
            @enderror

            <p>
                <label for="password">Password</label>
                <input id="password" name="password" type="password" required>
            </p>

            @error('password')
                <p role="alert">{{ $message }}</p>
            @enderror

            <p>
                <label for="remember">
                    <input id="remember" name="remember" type="checkbox" value="1">
                    Remember me
                </label>
            </p>

            <button type="submit">Log in</button>
        </form>
    </main>
</body>
</html>
