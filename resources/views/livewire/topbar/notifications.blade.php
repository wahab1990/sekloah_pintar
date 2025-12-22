<div x-data="{ open: false }" class="relative">
    <button @click="open = !open"
        class="relative flex items-center justify-center w-10 h-10 rounded-full hover:bg-gray-700/30 transition">
        <x-heroicon-o-bell class="w-5 h-5 text-gray-400" />
        @if(($unreadCount ?? 0) > 0)
            <span class="absolute top-1 right-1 bg-red-500 text-white text-[10px] font-bold rounded-full px-1.5">
                {{ $unreadCount }}
            </span>
        @endif
    </button>

    <div x-show="open" @click.away="open = false" x-transition
        class="absolute right-0 mt-2 w-80 bg-gray-800 text-gray-200 rounded-lg shadow-xl border border-gray-700 z-50"
        style="max-height:380px; overflow-y:auto;">
        <div class="px-4 py-2 border-b border-gray-700 font-semibold">
            🔔 Notifikasi
        </div>

        @forelse ($notifications ?? [] as $notif)
            <div class="px-4 py-3 border-b border-gray-700 hover:bg-gray-700/50 cursor-pointer"
                wire:click="markAsRead({{ $notif->id }})">
                <p class="text-sm font-medium text-gray-100">{{ $notif->title }}</p>
                <p class="text-xs text-gray-400">{{ $notif->message }}</p>
                <p class="text-[11px] text-gray-500 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
            </div>
        @empty
            <div class="px-4 py-4 text-center text-sm text-gray-400">Tidak ada notifikasi.</div>
        @endforelse
    </div>
</div>
