@php
    $statePath = $getStatePath();
    $icons = $getIcons();
@endphp

<x-filament::fieldset
    :label="$getLabel()"
    :helper-text="$getHelperText()"
    class="space-y-2"
>
    <div
    x-data="{
    open: false,
    search: '',
    icons: @js($icons),
    selected: null,

    init() {
        this.selected = this.$wire.get('{{ $statePath }}');
    },

    get filteredIcons() {
        if (!this.open && !this.search) {
            return [];
        }
        if (!this.search) {
            return this.icons;
        }
        return this.icons.filter(i =>
            i.toLowerCase().includes(this.search.toLowerCase())
        );
    },
}"
x-init="init()"
class="space-y-2"
>

        {{-- ⚡ Input + Preview --}}
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-xl flex items-center justify-center bg-gray-100 dark:bg-gray-800 border border-gray-200 dark:border-gray-700">
                <template x-if="selected">
                    <ion-icon :name="selected" class="text-3xl" style="color:var(--primary-600)"></ion-icon>
                </template>
                <template x-if="!selected">
                    <span class="text-xs text-gray-400 text-center px-1">
                        Tidak ada icon
                    </span>
                </template>
            </div>

            <div class="flex-1">
                <input
                    type="text"
                    x-model="selected"
                    class="w-full text-sm border-gray-300 rounded-lg dark:bg-gray-900 dark:border-gray-700 dark:text-gray-100"
                    placeholder="Pilih icon..."
                    readonly
                >
                <p class="text-xs text-gray-500 mt-1">
                    Klik tombol Pilih Icon untuk memilih dari daftar.
                </p>
            </div>

            <x-filament::button
                type="button"
                color="primary"
                size="sm"
                x-on:click="open = true"
            >
                Pilih Icon
            </x-filament::button>
        </div>

        {{-- 🎯 Modal Picker --}}
        <div
            x-show="open"
            x-cloak
            class="fixed inset-0 z-50 flex items-start justify-center bg-black/40 overflow-y-auto"
            style="padding: 40px 0;"
        >
            <div
                class="bg-white dark:bg-gray-900 rounded-2xl shadow-2xl w-full max-w-3xl max-h-[85vh] flex flex-col"
                x-on:click.outside="open = false"
                @keydown.escape.window="open = false"
            >

                {{-- Header --}}
                <div class="px-4 py-3 border-b border-gray-200 dark:border-gray-800 flex items-center justify-between">
                    <div>
                        <h2 class="font-semibold text-gray-800 dark:text-gray-100 text-sm">
                            Pilih Icon Ionicons
                        </h2>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Cari icon berdasarkan nama.
                        </p>
                    </div>
                    <button
                        type="button"
                        class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"
                        x-on:click="open = false"
                    >
                        ✕
                    </button>
                </div>

                {{-- Search --}}
                <div class="p-4 border-b border-gray-200 dark:border-gray-800">
                    <div class="flex items-center gap-3">
                        <div class="flex-1 relative">
                            <x-filament::input
                                type="text"
                                placeholder="Cari icon, contoh: school, home, chat..."
                                x-model="search"
                                class="w-full pl-9"
                            />
                           
                        </div>
                        <span class="text-xs text-gray-500 dark:text-gray-400">
                            Dipilih: <span class="font-semibold" x-text="selected || '-'"></span>
                        </span>
                    </div>
                </div>

                {{-- Icon Grid (scrollable area) --}}
                <div class="p-4 overflow-y-auto flex-1 min-h-0">
                    <template x-if="filteredIcons.length === 0">
                        <p class="text-xs text-gray-500 dark:text-gray-400 italic">
                            Icon tidak ditemukan.
                        </p>
                    </template>

                    <div class="grid grid-cols-4 sm:grid-cols-6 md:grid-cols-8 gap-3">
                        <template x-for="icon in filteredIcons" :key="icon">
                            <button
                                type="button"
                                class="group flex flex-col items-center justify-center p-2 rounded-xl border text-[10px] text-center
                                       border-gray-200 dark:border-gray-800 bg-gray-50 dark:bg-gray-800/60
                                       hover:border-primary-500 hover:bg-primary-50 dark:hover:bg-primary-900/30
                                       transition cursor-pointer"
                                :class="{
                                    'ring-2 ring-primary-500 border-primary-500 bg-primary-50 dark:bg-primary-900/50': selected === icon
                                }"
                                x-on:click="
                                    selected = icon;
                                    $wire.set('{{ $statePath }}', icon);
                                    open = false;
                                "
                            >
                                <ion-icon
                                    :name="icon"
                                    class="text-2xl mb-1 group-hover:scale-110 transition-transform"
                                    style="color:var(--primary-600)"
                                ></ion-icon>
                                <span class="truncate w-full" x-text="icon"></span>
                            </button>
                        </template>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-filament::fieldset>
