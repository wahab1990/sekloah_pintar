{{-- ================= MODAL PRODUK ================= --}}
<div
    x-show="show"
    x-transition
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center
           bg-black/60 dark:bg-black/80 p-4">

    <div
        @click.outside="close()"
        class="w-full max-w-3xl rounded-2xl overflow-hidden
               bg-white dark:bg-slate-900
               shadow-xl border
               border-gray-200 dark:border-white/10">

        {{-- ================= HEADER ================= --}}
        <div class="p-6 border-b border-gray-200 dark:border-white/10
                    flex justify-between items-start">

            <div>
                <h2 class="text-xl font-bold text-gray-800 dark:text-white"
                    x-text="produk.nama"></h2>

                <p class="text-sm text-gray-500 dark:text-gray-400"
                    x-text="produk.kategori"></p>
            </div>

            <button @click="close()"
                class="text-gray-400 hover:text-gray-600
                       dark:hover:text-white text-xl transition">
                ✕
            </button>
        </div>

        {{-- ================= BODY ================= --}}
        <div class="p-6 space-y-6 max-h-[70vh] overflow-y-auto
                    text-gray-700 dark:text-gray-300">

            {{-- DESKRIPSI --}}
            <p x-text="produk.deskripsi"></p>

            {{-- FITUR --}}
            <div>
                <h3 class="font-semibold mb-2 text-gray-800 dark:text-white">
                    Fitur Utama
                </h3>

                <ul class="list-disc list-inside text-sm space-y-1">
                    <template x-for="f in fiturList()" :key="f">
                        <li x-text="f"></li>
                    </template>
                </ul>
            </div>

            {{-- PILIH MODEL --}}
            <div>
                <h3 class="font-semibold mb-3 text-gray-800 dark:text-white">
                    Pilih Model Pembelian
                </h3>

                <div class="grid md:grid-cols-2 gap-3">
                    <template x-for="m in produk.models" :key="m">
                        <label
                            class="rounded-xl p-4 cursor-pointer transition border
                                   bg-gray-50 dark:bg-slate-950
                                   border-gray-200 dark:border-white/10
                                   hover:border-brand/60"
                            :class="selectedModel === m
                                ? 'border-brand bg-brand/5 dark:bg-brand/10'
                                : ''">

                            <input type="radio" class="hidden"
                                :value="m"
                                x-model="selectedModel">

                            <div class="font-semibold text-gray-800 dark:text-white"
                                x-text="label(m)"></div>

                            <div class="text-brand text-lg font-bold mt-1">
                                Rp <span x-text="format(produk.prices[m])"></span>
                            </div>

                            <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                Pilih model ini
                            </div>
                        </label>
                    </template>
                </div>
            </div>
        </div>

        {{-- ================= FOOTER ================= --}}
        <div class="p-6 border-t border-gray-200 dark:border-white/10
                    grid md:grid-cols-3 gap-3 items-center">

            {{-- DEMO --}}
            <template x-if="produk.demo">
                <a :href="produk.demo"
                    target="_blank"
                    class="text-center py-3 rounded-xl
                          border border-brand text-brand
                          hover:bg-brand hover:text-white transition">
                    Demo
                </a>
            </template>

            {{-- WA --}}
            <a :href="waLink()"
                target="_blank"
                class="text-center py-3 rounded-xl
                      bg-secondary text-white
                      hover:opacity-90 transition">
                Konsultasi
            </a>

            {{-- CHECKOUT --}}
            <a
                :href="checkoutLink()"
                :class="!selectedModel
                    ? 'opacity-50 pointer-events-none'
                    : ''"
                class="text-center py-3 rounded-xl
                       bg-brand text-white font-semibold
                       hover:opacity-90 transition">
                Beli Sekarang
            </a>
        </div>

    </div>
</div>

{{-- ================= ALPINE SCRIPT ================= --}}
<script>
    function produkModal() {
        return {
            show: false,
            produk: {},
            selectedModel: null,

            open(data) {
                this.produk = data;
                this.selectedModel = data.models?.[0] ?? null;
                this.show = true;
            },

            close() {
                this.show = false;
            },

            /* ================= CHECKOUT ================= */
            checkoutLink() {
                if (!this.selectedModel || !this.produk.id) return '#';

                // SESUAI ROUTE:
                // Route::get('/member/checkout/{produk}', ...)
                return `{{ url('/member/checkout') }}/${this.produk.id}?model=${this.selectedModel}`;
            },

            /* ================= HELPER ================= */
            fiturList() {
                return this.produk.fitur ?
                    this.produk.fitur.split('\n') :
                    [];
            },

            label(m) {
                return {
                    lepas: 'Beli Putus',
                    bulanan: 'Lisensi Bulanan',
                    tahunan: 'Lisensi Tahunan',
                    subdomain: 'SaaS (Subdomain)',
                    domain_kami: 'Domain & Hosting'
                } [m] ?? m;
            },

            format(n) {
                return new Intl.NumberFormat('id-ID').format(n || 0);
            },

            waLink() {
                return `https://wa.me/{{ company()->no_wa }}?text=` +
                    encodeURIComponent(
                        `Halo, saya tertarik dengan produk ${this.produk.nama}
Model: ${this.label(this.selectedModel)}`
                    );
            }
        }
    }
</script>