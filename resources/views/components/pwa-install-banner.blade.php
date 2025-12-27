<div
    x-data="pwaInstaller()"
    x-init="init()"
    x-show="show"
    x-cloak
    class="mb-5 rounded-3xl border border-white/10 bg-white/5 p-4 md:p-5"
>
    <div class="flex items-start gap-4">
        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-indigo-500 via-sky-500 to-emerald-400"></div>
        <div class="flex-1">
            <div class="font-semibold">Install Aplikasi (PWA)</div>
            <div class="text-sm text-slate-300 mt-1">
                Biar akses lebih cepat, tanpa ribet buka browser.
            </div>

            <div class="mt-3 flex flex-wrap gap-2">
                <button
                    x-show="canInstall"
                    @click="install()"
                    class="px-4 py-2 rounded-2xl bg-indigo-500 hover:bg-indigo-600 text-white text-sm shadow-lg shadow-indigo-500/20"
                >
                    Install Sekarang
                </button>

                <button
                    @click="dismiss()"
                    class="px-4 py-2 rounded-2xl bg-white/5 hover:bg-white/10 border border-white/10 text-sm"
                >
                    Nanti
                </button>
            </div>

            <div x-show="showManual" class="mt-3 text-xs text-slate-400">
                Jika tombol install tidak muncul: buka menu browser → <b>Add to Home Screen</b>.
            </div>
        </div>
    </div>
</div>
