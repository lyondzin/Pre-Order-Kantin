<div class="mt-10 rounded-2xl border border-gray-100 overflow-hidden"
     x-data="chat('{{ route('orders.messages', $order) }}', '{{ csrf_token() }}')" x-init="start()">
    <div class="px-5 py-3 bg-gray-50 border-b border-gray-100 text-sm font-bold text-gray-700">
        Chat · Pesanan #{{ $order->id }}
    </div>
    <div x-ref="box" class="h-80 overflow-y-auto p-4 space-y-2 bg-slate-50">
        <p x-show="messages.length === 0" class="text-center text-xs text-gray-400 mt-8">Belum ada pesan.</p>
        <template x-for="m in messages" :key="m.id">
            <div :class="m.mine ? 'flex justify-end' : 'flex justify-start'">
                <div :class="m.mine ? 'bg-indigo-600 text-white' : 'bg-white border border-gray-200 text-gray-800'"
                     class="max-w-[75%] px-3 py-2 rounded-2xl text-sm">
                    <div x-text="m.body" class="whitespace-pre-wrap break-words"></div>
                    <div class="text-[10px] opacity-70 text-right mt-1">
                        <span x-text="m.time"></span>
                        <span x-show="m.mine" x-text="m.read ? '✓✓ Dibaca' : '✓ Terkirim'"></span>
                    </div>
                </div>
            </div>
        </template>
    </div>
    <form @submit.prevent="send()" class="flex gap-2 p-3 border-t border-gray-100 bg-white">
        <input x-model="body" maxlength="1000" placeholder="Tulis pesan..." class="flex-1 rounded-xl border-gray-200 text-sm">
        <button :disabled="sending" class="px-5 py-2 bg-indigo-600 text-white text-sm font-bold rounded-xl">Kirim</button>
    </form>
</div>

<script>
function chat(url, token) {
    return {
        messages: [], body: '', sending: false,
        async load() {
            const r = await fetch(url, { headers: { Accept: 'application/json' } });
            if (!r.ok) return;
            const box = this.$refs.box;
            const stick = box.scrollHeight - box.scrollTop - box.clientHeight < 60;
            this.messages = await r.json();
            if (stick) this.$nextTick(() => box.scrollTop = box.scrollHeight);
        },
        start() { this.load(); setInterval(() => this.load(), 3000); },
        async send() {
            if (!this.body.trim() || this.sending) return;
            this.sending = true;
            await fetch(url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': token },
                body: JSON.stringify({ body: this.body }),
            });
            this.body = ''; this.sending = false;
            await this.load();
            this.$refs.box.scrollTop = this.$refs.box.scrollHeight;
        },
    };
}
</script>