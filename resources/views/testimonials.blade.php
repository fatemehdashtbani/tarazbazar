@extends('layouts.home')

@section('title', 'نظرات مشتریان')
@section('page-heading', 'نظرات مشتریان')
@section('meta_description', 'نظر فروشندگان درباره تراز بازار و تجربه‌شان از فروش، فاکتور و حسابداری در یک پنل. نظر خود را هم ثبت کنید.')

@section('navigation')
    @include('layouts.partials.public-navigation', ['active' => 'testimonials'])
@endsection

@section('content')
    <div class="flex w-full flex-col gap-10">
        <section class="mx-auto max-w-3xl text-center">
            <h2 class="text-xl font-semibold leading-tight tracking-tight sm:text-3xl">نظرات مشتریان</h2>
            <p class="mt-3 text-sm leading-7 text-slate-600 dark:text-slate-300">
                تجربه فروشندگان و مشتریان تراز بازار را بخوانید و نظر خود را با ما در میان بگذارید.
            </p>
            <div class="mt-5 flex flex-wrap items-center justify-center gap-3">
                <a href="#testimonial-form" class="rounded-lg bg-slate-900 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-slate-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white">
                    ثبت نظر
                </a>
                <a href="{{ url('/') }}#testimonials" class="rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-medium text-slate-800 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">
                    بازگشت به صفحه اصلی
                </a>
            </div>
        </section>

        <section aria-labelledby="all-testimonials-title" class="w-full">
            <h2 id="all-testimonials-title" class="mb-4 text-center text-lg font-semibold text-slate-900 dark:text-white">همه نظرات</h2>

            @if ($testimonials->isEmpty())
                <p class="rounded-2xl border border-slate-200 bg-white p-6 text-center text-sm text-slate-600 shadow-sm dark:border-slate-800 dark:bg-slate-900 dark:text-slate-400">
                    هنوز نظری ثبت نشده است. اولین نظر را شما ثبت کنید.
                </p>
            @else
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($testimonials as $testimonial)
                        <figure class="flex flex-col rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                            <div class="flex items-center gap-0.5 text-base" aria-label="امتیاز {{ \App\Support\PersianDigits::of($testimonial->rating) }} از ۵">
                                @for ($star = 1; $star <= 5; $star++)
                                    <span class="{{ $star <= $testimonial->rating ? 'text-amber-400' : 'text-slate-300 dark:text-slate-700' }}" aria-hidden="true">★</span>
                                @endfor
                            </div>
                            <blockquote class="mt-3 flex-1 text-sm leading-7 text-slate-600 dark:text-slate-300">
                                {{ $testimonial->body }}
                            </blockquote>
                            <figcaption class="mt-4 border-t border-slate-200 pt-3 text-sm dark:border-slate-800">
                                <span class="block font-semibold text-slate-900 dark:text-white">{{ $testimonial->author_name }}</span>
                                @if (filled($testimonial->author_title))
                                    <span class="mt-0.5 block text-xs text-slate-500 dark:text-slate-400">{{ $testimonial->author_title }}</span>
                                @endif
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            @endif
        </section>

        <section id="testimonial-form" class="mx-auto w-full max-w-2xl scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6 dark:border-slate-800 dark:bg-slate-900">
            <h2 class="text-base font-semibold text-slate-900 dark:text-white">ثبت نظر</h2>
            <p class="mt-2 text-sm leading-7 text-slate-600 dark:text-slate-400">
                نظر شما پس از تأیید تیم تراز بازار در این صفحه نمایش داده می‌شود.
            </p>

            <form method="POST" action="{{ route('testimonials.store') }}" class="mt-5 flex flex-col gap-4">
                @csrf

                <div class="flex flex-col gap-1">
                    <label for="author_name" class="text-sm font-medium text-slate-700 dark:text-slate-200">نام شما</label>
                    <input id="author_name" name="author_name" type="text" value="{{ old('author_name') }}" required maxlength="255" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-slate-500 focus:outline-none dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100">
                </div>

                <div class="flex flex-col gap-1">
                    <label for="author_title" class="text-sm font-medium text-slate-700 dark:text-slate-200">
                        عنوان یا نام فروشگاه <span class="text-xs font-normal text-slate-500 dark:text-slate-400">(اختیاری)</span>
                    </label>
                    <input id="author_title" name="author_title" type="text" value="{{ old('author_title') }}" maxlength="255" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-slate-500 focus:outline-none dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100">
                </div>

                <div class="flex flex-col gap-1">
                    <label for="rating" class="text-sm font-medium text-slate-700 dark:text-slate-200">امتیاز</label>
                    <select id="rating" name="rating" required class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-slate-500 focus:outline-none dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100">
                        @foreach ([5, 4, 3, 2, 1] as $rating)
                            <option value="{{ $rating }}" @selected((int) old('rating', 5) === $rating)>{{ $rating }} از ۵</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex flex-col gap-1">
                    <label for="body" class="text-sm font-medium text-slate-700 dark:text-slate-200">متن نظر</label>
                    <textarea id="body" name="body" rows="4" required minlength="10" maxlength="2000" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm leading-7 text-slate-800 focus:border-slate-500 focus:outline-none dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100">{{ old('body') }}</textarea>
                </div>

                <button type="submit" class="self-start rounded-lg bg-slate-900 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-slate-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white">
                    ثبت نظر
                </button>
            </form>
        </section>

        @include('layouts.partials.footer')
    </div>
@endsection
