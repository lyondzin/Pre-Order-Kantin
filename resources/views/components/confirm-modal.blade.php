<div x-data="confirmModal()" x-cloak x-show="open" @keydown.escape.window="open = false"
     class="fixed inset-0 z-[100] flex items-center justify-center p-4">
    <div x-show="open" x-transition.opacity @click="open = false" class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm"></div>

    <div x-show="open" x-transition class="relative w-full max-w-sm bg-white rounded-3xl shadow-2xl p-7 text-center">
        <span class="w-16 h-16 mx-auto rounded-full grid place-items-center text-3xl"
              :class="tone === 'danger' ? 'bg-rose-50' : 'bg-indigo-50'"
              x-text="tone === 'danger' ? '⚠️' : '❓'"></span>
        <h3 class="mt-4 text-xl font-extrabold text-slate-900" x-text="title"></h3>
        <p class="mt-2 text-sm text-slate-500" x-show="text" x-text="text"></p>

        <div class="mt-6 grid grid-cols-2 gap-3">
            <button type="button" @click="open = false"
                    class="py-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold transition"
                    x-text="cancel"></button>
            <button type="button" @click="accept()"
                    :class="tone === 'danger' ? 'bg-rose-600 hover:bg-rose-700' : 'bg-indigo-600 hover:bg-indigo-700'"
                    class="py-3 rounded-2xl text-white text-sm font-bold transition"
                    x-text="button"></button>
        </div>
    </div>
</div>

<script>
function confirmModal() {
    return {
        open: false, title: '', text: '', button: 'Ya', cancel: 'Kembali', tone: 'primary', form: null,
        init() {
            document.addEventListener('submit', (e) => {
                const f = e.target;
                if (!f.dataset || !f.dataset.confirm) return;
                e.preventDefault();
                this.title = f.dataset.confirm;
                this.text = f.dataset.confirmText || '';
                this.button = f.dataset.confirmButton || 'Ya, lanjutkan';
                this.cancel = f.dataset.confirmCancel || 'Kembali';
                this.tone = f.dataset.confirmTone || 'primary';
                this.form = f;
                this.open = true;
            });
        },
        accept() {
            this.open = false;
            this.form.submit();
        },
    };
}
</script>