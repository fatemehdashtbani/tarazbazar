<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') - Taraz Bazaar</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css'])
    @endif
</head>
<body class="min-h-screen bg-slate-100 text-slate-900 antialiased dark:bg-slate-950 dark:text-slate-100">
    <div class="flex min-h-screen">
        <aside class="hidden w-64 shrink-0 flex-col bg-slate-900 px-4 py-6 text-slate-100 md:flex dark:bg-slate-900/80">
            <div class="px-2">
                <p class="text-lg font-semibold tracking-tight">Taraz Bazaar</p>
                <p class="mt-1 text-xs uppercase tracking-wider text-slate-400">Platform admin</p>
            </div>

            <nav class="mt-8 flex flex-col gap-1">
                <a
                    href="{{ route('admin.dashboard') }}"
                    @class([
                        'rounded-md px-3 py-2 text-sm font-medium transition',
                        'bg-slate-800 text-white' => request()->routeIs('admin.dashboard'),
                        'text-slate-300 hover:bg-slate-800 hover:text-white' => ! request()->routeIs('admin.dashboard'),
                    ])
                    @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif
                >
                    Dashboard
                </a>
            </nav>

            <div class="mt-auto border-t border-slate-800 pt-4">
                <p class="truncate px-2 text-sm text-slate-300">{{ auth()->user()->name }}</p>
                <form method="POST" action="{{ route('logout') }}" class="mt-2">
                    @csrf
                    <button type="submit" class="w-full rounded-md px-2 py-2 text-left text-sm text-slate-400 transition hover:bg-slate-800 hover:text-white">
                        Log out
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="flex items-center justify-between gap-4 border-b border-slate-200 bg-white px-4 py-4 md:px-8 dark:border-slate-800 dark:bg-slate-900">
                <div class="min-w-0">
                    <p class="text-xs uppercase tracking-wider text-slate-500 md:hidden dark:text-slate-400">Taraz Bazaar</p>
                    <h1 class="truncate text-lg font-semibold">@yield('heading', 'Admin')</h1>
                </div>

                <div class="flex items-center gap-3">
                    <span class="hidden text-sm text-slate-500 sm:inline dark:text-slate-400">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="md:hidden">
                        @csrf
                        <button type="submit" class="rounded-md border border-slate-300 px-3 py-1.5 text-sm text-slate-700 dark:border-slate-700 dark:text-slate-200">
                            Log out
                        </button>
                    </form>
                </div>
            </header>

            <main class="flex-1 px-4 py-6 md:px-8">
                @if (session('status'))
                    <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800 dark:border-green-500/30 dark:bg-green-500/10 dark:text-green-300" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-300" role="alert">
                        <ul class="flex flex-col gap-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
