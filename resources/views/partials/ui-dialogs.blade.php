<!-- ShopNext Modern Confirmation Modal & Toast Notification System -->
<div id="shopnextConfirmModal"
     class="hidden fixed inset-0 z-[100] bg-slate-950/70 backdrop-blur-xs flex items-center justify-center p-4 transition-opacity duration-200"
     role="dialog"
     aria-modal="true"
     aria-labelledby="shopnextConfirmTitle">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-7 border border-slate-200 shadow-2xl transform transition-all duration-200">
        <div class="flex items-start gap-4">
            <div id="shopnextConfirmIconWrap" class="w-12 h-12 rounded-2xl bg-rose-50 border border-rose-200 text-rose-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                </svg>
            </div>
            <div class="min-w-0 flex-1">
                <h3 id="shopnextConfirmTitle" class="text-base sm:text-lg font-black text-slate-900 font-display tracking-tight">
                    Confirm Action
                </h3>
                <p id="shopnextConfirmMessage" class="text-xs sm:text-sm text-slate-600 mt-1.5 leading-relaxed font-medium">
                    Are you sure you want to proceed?
                </p>
            </div>
        </div>

        <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-end gap-2.5">
            <button type="button"
                    id="shopnextConfirmCancelBtn"
                    onclick="closeShopNextConfirm()"
                    class="h-10 px-4 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition cursor-pointer">
                Cancel
            </button>
            <button type="button"
                    id="shopnextConfirmOkBtn"
                    class="h-10 px-5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold shadow-sm shadow-rose-600/25 transition cursor-pointer flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.4" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                </svg>
                <span id="shopnextConfirmOkText">Yes, Confirm</span>
            </button>
        </div>
    </div>
</div>

<!-- Modern Toast Container -->
<div id="shopnextToastContainer" class="fixed bottom-5 right-5 z-[110] flex flex-col gap-2.5 max-w-sm w-[calc(100vw-2.5rem)] pointer-events-none"></div>

<script>
    (function () {
        let pendingForm = null;
        let pendingCallback = null;

        window.openShopNextConfirm = function (options) {
            const modal = document.getElementById('shopnextConfirmModal');
            const titleEl = document.getElementById('shopnextConfirmTitle');
            const msgEl = document.getElementById('shopnextConfirmMessage');
            const okTextEl = document.getElementById('shopnextConfirmOkText');
            const okBtn = document.getElementById('shopnextConfirmOkBtn');
            const cancelBtn = document.getElementById('shopnextConfirmCancelBtn');
            const iconWrap = document.getElementById('shopnextConfirmIconWrap');

            if (!modal) return;

            const isInfo = options.type === 'info';
            titleEl.textContent = options.title || 'Confirm Action';
            msgEl.textContent = options.message || 'Are you sure you want to proceed?';
            okTextEl.textContent = options.confirmText || (isInfo ? 'Got It' : 'Yes, Confirm');

            if (isInfo) {
                cancelBtn.classList.add('hidden');
                okBtn.className = 'h-10 px-5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold shadow-sm shadow-indigo-600/25 transition cursor-pointer flex items-center gap-1.5';
                iconWrap.className = 'w-12 h-12 rounded-2xl bg-indigo-50 border border-indigo-200 text-indigo-600 flex items-center justify-center shrink-0';
                iconWrap.innerHTML = '<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" /></svg>';
            } else {
                cancelBtn.classList.remove('hidden');
                okBtn.className = 'h-10 px-5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold shadow-sm shadow-rose-600/25 transition cursor-pointer flex items-center gap-1.5';
                iconWrap.className = 'w-12 h-12 rounded-2xl bg-rose-50 border border-rose-200 text-rose-600 flex items-center justify-center shrink-0';
                iconWrap.innerHTML = '<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" /></svg>';
            }

            pendingForm = options.form || null;
            pendingCallback = options.onConfirm || null;

            modal.classList.remove('hidden');
            okBtn.focus();
        };

        window.closeShopNextConfirm = function () {
            const modal = document.getElementById('shopnextConfirmModal');
            if (modal) modal.classList.add('hidden');
            pendingForm = null;
            pendingCallback = null;
        };

        window.showShopNextAlert = function (title, message, type = 'info') {
            window.openShopNextConfirm({
                title: title,
                message: message,
                type: type,
                confirmText: 'Okay'
            });
        };

        window.showShopNextToast = function (message, type = 'info') {
            const container = document.getElementById('shopnextToastContainer');
            if (!container) return;

            const palette = {
                success: { wrap: 'bg-emerald-50 border-emerald-200 text-emerald-950', icon: 'bg-emerald-600 text-white', svg: '<path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />' },
                error:   { wrap: 'bg-rose-50 border-rose-200 text-rose-950', icon: 'bg-rose-600 text-white', svg: '<path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />' },
                warning: { wrap: 'bg-amber-50 border-amber-200 text-amber-950', icon: 'bg-amber-600 text-white', svg: '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008v.008H12v-.008z" />' },
                info:    { wrap: 'bg-indigo-50 border-indigo-200 text-indigo-950', icon: 'bg-indigo-600 text-white', svg: '<path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />' },
            }[type] || { wrap: 'bg-indigo-50 border-indigo-200 text-indigo-950', icon: 'bg-indigo-600 text-white', svg: '' };

            const toast = document.createElement('div');
            toast.className = `pointer-events-auto p-3.5 rounded-2xl border shadow-xl flex items-center justify-between gap-3 transition-all duration-300 ${palette.wrap}`;
            toast.innerHTML = `
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 shadow-sm ${palette.icon}">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">${palette.svg}</svg>
                    </div>
                    <span class="text-xs font-bold leading-snug break-words"></span>
                </div>
                <button type="button" class="p-1 rounded-lg opacity-70 hover:opacity-100 transition cursor-pointer shrink-0" onclick="this.closest('div').remove()">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            `;
            toast.querySelector('span').textContent = message;
            container.appendChild(toast);

            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transform = 'translateY(8px)';
                setTimeout(() => toast.remove(), 300);
            }, 4500);
        };

        document.addEventListener('DOMContentLoaded', function () {
            const okBtn = document.getElementById('shopnextConfirmOkBtn');
            const modal = document.getElementById('shopnextConfirmModal');

            if (okBtn) {
                okBtn.addEventListener('click', function () {
                    const formToSubmit = pendingForm;
                    const cb = pendingCallback;
                    window.closeShopNextConfirm();

                    if (formToSubmit) {
                        formToSubmit.dataset.confirmed = 'true';
                        formToSubmit.submit();
                    } else if (typeof cb === 'function') {
                        cb();
                    }
                });
            }

            if (modal) {
                modal.addEventListener('click', function (e) {
                    if (e.target === modal) window.closeShopNextConfirm();
                });
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') window.closeShopNextConfirm();
        });

        document.addEventListener('submit', function (e) {
            const form = e.target;
            if (form && form.dataset && form.dataset.confirm && form.dataset.confirmed !== 'true') {
                e.preventDefault();
                window.openShopNextConfirm({
                    title: form.dataset.confirmTitle || 'Confirm Action',
                    message: form.dataset.confirm,
                    confirmText: form.dataset.confirmBtn || 'Yes, Confirm',
                    form: form
                });
            }
        });
    })();
</script>
