<div class="md:hidden fixed bottom-0 inset-x-0 z-50 pointer-events-none">
    <div class="mx-auto max-w-7xl px-4 pb-4 pointer-events-auto">

        <div
            class="relative rounded-3xl
                   bg-white/95 dark:bg-slate-950/90
                   backdrop-blur
                   border border-gray-200 dark:border-white/10
                   shadow-2xl shadow-black/30">

            <div class="grid grid-cols-5 items-end text-center text-[11px] py-2">

                {{-- PRODUK --}}
                <a href="#produk"
                    class="flex flex-col items-center gap-1 py-2
                          text-gray-600 dark:text-gray-300
                          hover:text-brand transition active:scale-95">
                    <ion-icon name="cube-outline" class="text-xl"></ion-icon>
                    <span>Produk</span>
                </a>

                {{-- FLOW --}}
                <a href="#flow"
                    class="flex flex-col items-center gap-1 py-2
                          text-gray-600 dark:text-gray-300
                          hover:text-brand transition active:scale-95">
                    <ion-icon name="git-branch-outline" class="text-xl"></ion-icon>
                    <span>Flow</span>
                </a>

                {{-- CENTER CTA (WHATSAPP) --}}
                <a href="https://wa.me/{{ company()->no_wa }}"
                    target="_blank"
                    class="relative flex flex-col items-center justify-end">

                    <div
                        class="absolute left-1/2
                            top-50
                            -translate-x-1/2
                            -translate-y-1/2
                            w-16 h-16
                            rounded-full
                            bg-gradient-to-br from-green-500 to-emerald-600
                            flex items-center justify-center
                            text-white
                            shadow-xl shadow-green-500/40
                            ring-4 ring-white dark:ring-slate-950
                            active:scale-95 transition">

                        <ion-icon name="logo-whatsapp" class="text-2xl"></ion-icon>
                    </div>

                    <span class="mt-8 text-[10px] text-gray-700 dark:text-gray-300">

                    </span>
                </a>


                {{-- KONTAK --}}
                <a href="#kontak"
                    class="flex flex-col items-center gap-1 py-2
                          text-gray-600 dark:text-gray-300
                          hover:text-brand transition active:scale-95">
                    <ion-icon name="call-outline" class="text-xl"></ion-icon>
                    <span>Kontak</span>
                </a>

                {{-- PROFIL / LOGIN --}}
                <a href="{{ route('member.login') ?? '#' }}"
                    class="flex flex-col items-center gap-1 py-2
                          text-gray-600 dark:text-gray-300
                          hover:text-brand transition active:scale-95">
                    <ion-icon name="person-outline" class="text-xl"></ion-icon>
                    <span>Akun</span>
                </a>

            </div>
        </div>
    </div>
</div>