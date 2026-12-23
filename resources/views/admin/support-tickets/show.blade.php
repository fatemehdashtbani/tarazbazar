@use('App\Enums\SupportTicketStatus')
@use('App\Support\JalaliDate')

@extends('layouts.admin')

@section('title', 'جزئیات تیکت پشتیبانی')
@section('page-heading', 'جزئیات تیکت پشتیبانی')

@section('content')
    <div class="mb-6">
        <a
            href="{{ route('admin.support-tickets.index') }}"
            class="text-sm text-slate-500 underline-offset-4 hover:text-slate-900 hover:underline dark:text-slate-400 dark:hover:text-white"
        >
            بازگشت به تیکت‌های پشتیبانی
        </a>
        <h2 class="mt-2 text-2xl font-bold tracking-tight">#{{ $ticket->id }} — {{ $ticket->subject }}</h2>
        <div class="mt-2 flex flex-wrap items-center gap-2">
            <span @class([
                'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium',
                'bg-blue-100 text-blue-700 dark:bg-blue-500/10 dark:text-blue-300' => $ticket->status === SupportTicketStatus::Open,
                'bg-amber-100 text-amber-800 dark:bg-amber-500/10 dark:text-amber-300' => $ticket->status === SupportTicketStatus::InReview,
                'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300' => $ticket->status === SupportTicketStatus::Closed,
            ])>{{ $ticket->status->label() }}</span>
            <span class="text-xs text-slate-500 dark:text-slate-400">{{ $ticket->created_at !== null ? JalaliDate::format($ticket->created_at, '{Y}/{m}/{d} {H}:{i}') : '—' }}</span>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <h3 class="text-base font-semibold">اطلاعات فرستنده</h3>
            <dl class="mt-4 grid grid-cols-1 gap-x-6 gap-y-3 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-xs text-slate-500 dark:text-slate-400">نام</dt>
                    <dd class="mt-0.5 font-medium">{{ $ticket->name }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500 dark:text-slate-400">ایمیل</dt>
                    <dd class="mt-0.5" dir="ltr">{{ $ticket->email ?? '—' }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs text-slate-500 dark:text-slate-400">شماره تماس</dt>
                    <dd class="mt-0.5" dir="ltr">{{ $ticket->phone ?? '—' }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs text-slate-500 dark:text-slate-400">کد رهگیری</dt>
                    <dd class="mt-0.5 font-medium" dir="ltr">{{ $ticket->tracking_code ?? '—' }}</dd>
                </div>
            </dl>

            <div class="mt-5 border-t border-slate-200 pt-4 dark:border-slate-800">
                <h4 class="text-xs text-slate-500 dark:text-slate-400">متن پیام</h4>
                <p class="mt-2 whitespace-pre-line text-sm leading-7 text-slate-700 dark:text-slate-200">{{ $ticket->message }}</p>
            </div>

            <div class="mt-5 border-t border-slate-200 pt-4 dark:border-slate-800">
                <h4 class="text-xs text-slate-500 dark:text-slate-400">یادداشت داخلی (فقط برای مدیران)</h4>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">این یادداشت نه در صفحه پیگیری کاربر نمایش داده می‌شود و نه در ایمیل پاسخ ارسال می‌شود.</p>
                @if (filled($ticket->internal_note))
                    <div class="mt-3 rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm leading-7 text-amber-900 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-100">
                        <p class="whitespace-pre-line">{{ $ticket->internal_note }}</p>
                    </div>
                @else
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">یادداشت داخلی ثبت نشده است.</p>
                @endif
            </div>
        </section>

        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <h3 class="text-base font-semibold">پاسخ و وضعیت</h3>

            @if (filled($ticket->reply))
                <div class="mt-4 rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-sm dark:border-emerald-500/30 dark:bg-emerald-500/10">
                    <p class="text-xs text-emerald-700 dark:text-emerald-300">
                        پاسخ ثبت‌شده
                        @if ($ticket->replier !== null)
                            توسط {{ $ticket->replier->name }}
                        @endif
                        @if ($ticket->replied_at !== null)
                            — {{ JalaliDate::format($ticket->replied_at, '{Y}/{m}/{d} {H}:{i}') }}
                        @endif
                    </p>
                    <p class="mt-2 whitespace-pre-line leading-7 text-emerald-900 dark:text-emerald-100">{{ $ticket->reply }}</p>
                </div>
            @endif

            @if ($ticket->attachments->isNotEmpty())
                <div class="mt-4 border-t border-slate-200 pt-4 dark:border-slate-800">
                    <h4 class="text-xs text-slate-500 dark:text-slate-400">پیوست‌های پاسخ</h4>
                    <ul class="mt-2 flex flex-col gap-2 text-sm">
                        @foreach ($ticket->attachments as $attachment)
                            <li class="flex flex-wrap items-center justify-between gap-2">
                                <span>{{ $attachment->original_name }}</span>
                                <a
                                    href="{{ route('admin.support-tickets.attachments.download', [$ticket, $attachment]) }}"
                                    class="rounded-md border border-slate-300 px-3 py-1 text-xs font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
                                >
                                    دانلود
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.support-tickets.update', $ticket) }}" enctype="multipart/form-data" class="mt-4 flex flex-col gap-4">
                @csrf
                @method('PATCH')

                <div>
                    <label for="ticket-status" class="text-xs text-slate-500 dark:text-slate-400">وضعیت تیکت</label>
                    <select
                        id="ticket-status"
                        name="status"
                        required
                        class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                    >
                        @foreach (SupportTicketStatus::cases() as $statusOption)
                            <option value="{{ $statusOption->value }}" @selected(old('status', $ticket->status->value) === $statusOption->value)>{{ $statusOption->label() }}</option>
                        @endforeach
                    </select>
                    @error('status')
                        <p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="ticket-reply" class="text-xs text-slate-500 dark:text-slate-400">متن پاسخ</label>
                    <textarea
                        id="ticket-reply"
                        name="reply"
                        rows="6"
                        maxlength="5000"
                        class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm leading-7 text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                    >{{ old('reply', $ticket->reply) }}</textarea>
                    <p class="mt-1.5 text-xs text-slate-500 dark:text-slate-400">با ثبت یا تغییر پاسخ، ایمیل اطلاع‌رسانی به نشانی کاربر ارسال می‌شود.</p>
                    @error('reply')
                        <p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="ticket-attachments" class="text-xs text-slate-500 dark:text-slate-400">پیوست‌های پاسخ (اختیاری)</label>
                    <input
                        id="ticket-attachments"
                        name="attachments[]"
                        type="file"
                        multiple
                        class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition file:mr-3 file:rounded-md file:border-0 file:bg-slate-100 file:px-3 file:py-1 file:text-xs file:font-medium file:text-slate-700 focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 dark:file:bg-slate-700 dark:file:text-slate-200"
                    >
                    <p class="mt-1.5 text-xs text-slate-500 dark:text-slate-400">حداکثر ۵ فایل، هر فایل تا ۵ مگابایت. فرمت‌های مجاز: تصویر، PDF، TXT، ZIP و Word.</p>
                    @error('attachments')
                        <p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                    @error('attachments.*')
                        <p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="ticket-internal-note" class="text-xs text-slate-500 dark:text-slate-400">یادداشت داخلی (اختیاری)</label>
                    <textarea
                        id="ticket-internal-note"
                        name="internal_note"
                        rows="3"
                        maxlength="5000"
                        placeholder="یادداشت فقط برای مدیران؛ کاربر این متن را نمی‌بیند."
                        class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm leading-7 text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                    >{{ old('internal_note', $ticket->internal_note) }}</textarea>
                    @error('internal_note')
                        <p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <button
                    type="submit"
                    class="self-start rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white"
                >
                    ذخیره پاسخ و وضعیت
                </button>
            </form>
        </section>
    </div>
@endsection
