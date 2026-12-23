@php
    $activeItem = $active ?? '';
    $linkClass = fn (string $key): string => 'flex items-center gap-2 rounded-lg px-4 py-3 text-sm transition hover:bg-white/5 '
        .($key === $activeItem ? 'text-white' : 'text-slate-400 hover:text-white');
@endphp

    <a href="{{ url('/') }}" class="{{ $linkClass('home') }}">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 486.988 486.988" fill="currentColor" class="h-5 w-5 shrink-0" aria-hidden="true">
            <path d="M16.822,284.968h39.667v158.667c0,9.35,7.65,17,17,17h116.167c9.35,0,17-7.65,17-17V327.468h70.833v116.167c0,9.35,7.65,17,17,17h110.5c9.35,0,17-7.65,17-17V284.968h48.167c6.8,0,13.033-4.25,15.583-10.483c2.55-6.233,1.133-13.6-3.683-18.417L260.489,31.385c-6.517-6.517-17.283-6.8-23.8-0.283L5.206,255.785c-5.1,4.817-6.517,12.183-3.967,18.7C3.789,281.001,10.022,284.968,16.822,284.968z M248.022,67.368l181.333,183.6h-24.367c-9.35,0-17,7.65-17,17v158.667h-76.5V310.468c0-9.35-7.65-17-17-17H189.656c-9.35,0-17,7.65-17,17v116.167H90.489V267.968c0-9.35-7.65-17-17-17H58.756L248.022,67.368z"/>
        </svg>
        صفحه اصلی
    </a>
    <a href="{{ route('about') }}" class="{{ $linkClass('about') }}">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 shrink-0" aria-hidden="true">
            <circle cx="12" cy="12" r="9"/>
            <path d="M12 11v5M12 8h.01"/>
        </svg>
        درباره تراز بازار
    </a>
    <a href="{{ route('features') }}" class="{{ $linkClass('features') }}">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 shrink-0" aria-hidden="true">
            <path d="M4 6h16M4 12h16M4 18h16"/>
            <circle cx="8" cy="6" r="1.5"/>
            <circle cx="15" cy="12" r="1.5"/>
            <circle cx="10" cy="18" r="1.5"/>
        </svg>
        امکانات تراز بازار
    </a>
    <a href="{{ route('plans') }}" class="{{ $linkClass('plans') }}">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 shrink-0" aria-hidden="true">
            <rect x="3" y="4" width="18" height="16" rx="2"/>
            <path d="M3 10h18M9 10v10"/>
        </svg>
        تعرفه‌ها و پلن‌ها
    </a>
    <a href="{{ route('faq') }}" class="{{ $linkClass('faq') }}">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 shrink-0" aria-hidden="true">
            <circle cx="12" cy="12" r="9"/>
            <path d="M9.5 9a2.5 2.5 0 1 1 3.5 2.3c-.6.3-1 .9-1 1.6v.4"/>
            <path d="M12 17h.01"/>
        </svg>
        پرسش‌های پرتکرار
    </a>
    <a href="{{ route('testimonials') }}" class="{{ $linkClass('testimonials') }}">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 shrink-0" aria-hidden="true">
            <path d="M21 12a8 8 0 0 1-8 8H5l-2 2V12a8 8 0 0 1 8-8h2a8 8 0 0 1 8 8z"/>
            <path d="M8 10h8M8 14h5"/>
        </svg>
        نظرات مشتریان
    </a>
    <a href="{{ route('support') }}" class="{{ $linkClass('support') }}">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 shrink-0" aria-hidden="true">
            <path d="M4 12a8 8 0 0 1 16 0"/>
            <path d="M4 12v4a2 2 0 0 0 2 2h1v-6H6a2 2 0 0 0-2 2z"/>
            <path d="M20 12v4a2 2 0 0 1-2 2h-1v-6h1a2 2 0 0 1 2 2z"/>
            <path d="M17 18a3 3 0 0 1-3 3h-2"/>
        </svg>
        پشتیبانی و ثبت تیکت
    </a>
