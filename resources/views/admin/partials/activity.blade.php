@use('App\Support\JalaliDate')

@if ($logs->isEmpty())
    <p class="px-5 py-8 text-center text-sm text-slate-500 dark:text-slate-400">فعالیتی ثبت نشده است.</p>
@else
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
            <thead class="bg-slate-50 text-right text-xs uppercase tracking-wider text-slate-500 dark:bg-slate-900/60 dark:text-slate-400">
                <tr>
                    <th scope="col" class="px-5 py-3 font-medium">زمان</th>
                    <th scope="col" class="px-5 py-3 font-medium">فعالیت</th>
                    <th scope="col" class="px-5 py-3 font-medium">فروشگاه</th>
                    <th scope="col" class="px-5 py-3 font-medium">جزئیات</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                @foreach ($logs as $log)
                    <tr>
                        <td class="whitespace-nowrap px-5 py-3">{{ $log->created_at !== null ? JalaliDate::format($log->created_at, '{Y}/{m}/{d} {H}:{i}') : '—' }}</td>
                        <td class="px-5 py-3 font-medium">{{ $log->actionLabel() }}</td>
                        <td class="px-5 py-3">
                            @if ($log->store !== null)
                                <a href="{{ route('admin.stores.show', $log->store) }}" class="underline-offset-4 hover:underline">{{ $log->store->name }}</a>
                            @else
                                {{ $log->meta['store_name'] ?? '—' }}
                            @endif
                        </td>
                        <td class="px-5 py-3">{{ $log->details() !== '' ? $log->details() : '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if ($logs instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator)
        <div class="border-t border-slate-200 px-5 py-4 dark:border-slate-800">
            {{ $logs->links() }}
        </div>
    @endif
@endif
