<div
    id="confirm-modal"
    class="fixed inset-0 z-[70] hidden items-center justify-center bg-slate-900/60 p-4"
    role="dialog"
    aria-modal="true"
    aria-labelledby="confirm-modal-title"
>
    <div class="w-full max-w-md rounded-xl border border-slate-200 bg-white p-5 shadow-xl dark:border-slate-800 dark:bg-slate-900">
        <h2 id="confirm-modal-title" class="text-base font-semibold"></h2>
        <p id="confirm-modal-description" class="mt-1 text-sm leading-6 text-slate-500 dark:text-slate-400"></p>

        <form id="confirm-modal-form" method="POST" class="mt-4 flex flex-col gap-4">
            @csrf
            <input type="hidden" name="_method" id="confirm-modal-method" value="PATCH">
            <input type="hidden" name="status" id="confirm-modal-status" value="">

            <div>
                <label for="confirm-modal-reason" id="confirm-modal-reason-label" class="text-xs text-slate-500 dark:text-slate-400">دلیل</label>
                <textarea
                    id="confirm-modal-reason"
                    name="reason"
                    rows="3"
                    required
                    maxlength="500"
                    class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 outline-none transition focus:border-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                ></textarea>
            </div>

            <div class="flex justify-end gap-2">
                <button
                    type="button"
                    data-confirm-close
                    class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
                >
                    انصراف
                </button>
                <button
                    type="submit"
                    id="confirm-modal-submit"
                    class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white"
                >
                    تایید
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    (function () {
        var modal = document.getElementById('confirm-modal');

        if (!modal) {
            return;
        }

        var form = document.getElementById('confirm-modal-form');
        var methodInput = document.getElementById('confirm-modal-method');
        var statusInput = document.getElementById('confirm-modal-status');
        var title = document.getElementById('confirm-modal-title');
        var description = document.getElementById('confirm-modal-description');
        var reason = document.getElementById('confirm-modal-reason');
        var reasonLabel = document.getElementById('confirm-modal-reason-label');
        var submit = document.getElementById('confirm-modal-submit');

        function openModal(button) {
            form.action = button.dataset.action || '';
            methodInput.value = button.dataset.method || 'POST';
            statusInput.value = button.dataset.status || '';
            title.textContent = button.dataset.title || '';
            description.textContent = button.dataset.description || '';
            reasonLabel.textContent = button.dataset.reasonLabel || 'دلیل';
            submit.textContent = button.dataset.confirmLabel || 'تایید';
            reason.value = '';
            reason.required = true;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
            reason.focus();
        }

        function closeModal() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        }

        document.querySelectorAll('[data-confirm-open]').forEach(function (button) {
            button.addEventListener('click', function () {
                openModal(button);
            });
        });

        document.querySelectorAll('[data-confirm-close]').forEach(function (button) {
            button.addEventListener('click', closeModal);
        });

        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                closeModal();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeModal();
            }
        });
    })();
</script>
