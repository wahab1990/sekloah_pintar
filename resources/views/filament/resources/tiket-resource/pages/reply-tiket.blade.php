<x-filament::page>
    <div class="flex flex-col gap-6">

        {{-- HEADER --}}
        <div class="rounded-xl border border-gray-200 bg-white p-4
                    dark:border-gray-800 dark:bg-gray-900">
            <h2 class="text-base font-semibold text-gray-900 dark:text-gray-100">
                {{ $tiket->kode }} — {{ $tiket->subjek }}
            </h2>
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                Status: <span class="font-medium">{{ strtoupper($tiket->status) }}</span>
                · Prioritas: <span class="font-medium">{{ strtoupper($tiket->prioritas) }}</span>
            </p>
        </div>

        {{-- CHAT LIST --}}
        <div
    id="chat-box"
    class="flex flex-col gap-3 max-h-[60vh] overflow-y-auto rounded-xl
           border border-gray-200 bg-gray-50 p-4
           dark:border-gray-800 dark:bg-gray-950">

    @forelse ($balasan as $b)
        <div class="flex {{ $b->pengirim === 'admin' ? 'justify-end' : 'justify-start' }}">
            <div class="max-w-[75%] rounded-2xl px-4 py-2 text-sm leading-relaxed
                {{ $b->pengirim === 'admin'
                    ? 'bg-primary-600 text-white'
                    : 'bg-white text-gray-800 dark:bg-gray-800 dark:text-gray-100' }}">

                <div class="mb-1 text-[10px] uppercase tracking-wide opacity-70">
                    {{ $b->pengirim }}
                </div>

                <div class="whitespace-pre-line">
                    {{ $b->pesan }}
                </div>
            </div>
        </div>
    @empty
        <p class="text-center text-sm text-gray-500 dark:text-gray-400">
            Belum ada balasan
        </p>
    @endforelse
</div>


        {{-- INPUT --}}
        <div class="flex items-end gap-2">
            <textarea
                wire:model.defer="pesan"
                rows="3"
                class="w-full resize-none rounded-xl border border-gray-300 bg-white p-3 text-sm
                       text-gray-900 placeholder-gray-400 focus:border-primary-500 focus:ring-primary-500
                       dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-500"
                placeholder="Tulis balasan..."></textarea>

            <x-filament::button
                wire:click="kirim"
                size="md"
                icon="heroicon-o-paper-airplane">
                Kirim
            </x-filament::button>
        </div>

    </div>
    @push('scripts')
<script>
    function scrollChatToBottom() {
        const box = document.getElementById('chat-box');
        if (box) {
            box.scrollTop = box.scrollHeight;
        }
    }

    // saat pertama load
    document.addEventListener('DOMContentLoaded', () => {
        scrollChatToBottom();
    });

    // saat livewire dispatch event
    window.addEventListener('scroll-to-bottom', () => {
        scrollChatToBottom();
    });
</script>
@endpush

</x-filament::page>
