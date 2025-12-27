@extends('layouts.front')

@section('content')
<style>
    /* Floating + rotate (base life) */
    @keyframes floatLive {
        0% {
            transform: translateY(0) rotate(-1deg);
        }

        50% {
            transform: translateY(-26px) rotate(1deg);
        }

        100% {
            transform: translateY(0) rotate(-1deg);
        }
    }

    .animate-float-live {
        animation: floatLive 7s ease-in-out infinite;
    }

    /* Glow pulse */
    @keyframes glowPulse {

        0%,
        100% {
            opacity: 0.4;
            transform: scale(1);
        }

        50% {
            opacity: 0.65;
            transform: scale(1.15);
        }
    }

    .animate-glow-pulse {
        animation: glowPulse 6s ease-in-out infinite;
    }

    /* Perspective helper */
    .perspective {
        perspective: 1200px;
    }
</style>

{{-- ================= HERO ================= --}}
<section class="relative overflow-hidden
           bg-gradient-to-br from-brand via-brand/80 to-secondary
           text-white
           min-h-[100svh]
           flex items-center">

    {{-- BACKGROUND ORBS (DESKTOP ONLY) --}}
    <div class="hidden md:block absolute -top-32 -right-32 w-[30rem] h-[30rem]
                bg-secondary/30 rounded-full blur-3xl
                animate-orb"></div>

    <div class="hidden md:block absolute bottom-0 -left-32 w-[28rem] h-[28rem]
                bg-brand/30 rounded-full blur-3xl
                animate-orb-reverse"></div>

    <div class="max-w-7xl mx-auto px-6
                py-20 md:py-28
                grid md:grid-cols-2 gap-12 md:gap-16
                items-center relative z-10">

        {{-- LEFT CONTENT --}}
        <div class="space-y-6
                    text-center md:text-left
                    animate-fade-up">

            {{-- BADGE --}}
            <span class="inline-flex items-center gap-2
                         mx-auto md:mx-0
                         px-4 py-1.5 rounded-full text-sm
                         bg-white/15 border border-white/25 backdrop-blur">
                <ion-icon name="rocket-outline"></ion-icon>
                Aplikasi & Source Code
            </span>

            {{-- HEADLINE --}}
            <h1 class="text-3xl sm:text-4xl md:text-5xl xl:text-6xl
                       font-extrabold leading-tight">
                {{ company()->slogan }}
            </h1>

            {{-- SUBHEADLINE --}}
            <p class="text-base sm:text-lg md:text-xl
                      opacity-90 max-w-xl mx-auto md:mx-0">
                Aplikasi siap pakai untuk sekolah & UMKM —
                atau beli source code sepenuhnya.
            </p>

            {{-- MINI FEATURES --}}
            <div class="flex flex-wrap justify-center md:justify-start
                        gap-3 text-sm opacity-95">
                <span class="px-4 py-1.5 rounded-full bg-white/10 border border-white/15">
                    Domain / Subdomain
                </span>
                <span class="px-4 py-1.5 rounded-full bg-white/10 border border-white/15">
                    Verifikasi Admin
                </span>
                <span class="px-4 py-1.5 rounded-full bg-white/10 border border-white/15">
                    Beli Putus
                </span>
            </div>

            {{-- CTA --}}
            <div class="pt-4 flex flex-wrap justify-center md:justify-start gap-4">
                <a href="#"
                    class="inline-flex items-center gap-2
                          bg-secondary hover:bg-secondary/90
                          px-7 py-4 rounded-2xl font-semibold
                          shadow-xl shadow-black/30
                          hover:-translate-y-1 transition">
                    <ion-icon name="add-circle-outline" class="text-xl"></ion-icon>
                    Daftar Aplikasi
                </a>

                <a href="https://wa.me/{{ company()->no_wa }}"
                    target="_blank"
                    class="inline-flex items-center gap-2
                          bg-white/15 hover:bg-white/25
                          px-7 py-4 rounded-2xl font-semibold
                          shadow-xl shadow-black/30
                          hover:-translate-y-1 transition">
                    <ion-icon name="logo-whatsapp" class="text-xl"></ion-icon>
                    Konsultasi
                </a>
            </div>
        </div>

        {{-- RIGHT IMAGE --}}
        <div class="relative
                    hidden sm:block
                    mt-10 md:mt-0
                    perspective">

            {{-- GLOW (DESKTOP ONLY) --}}
            <div class="hidden md:block absolute inset-0
                        bg-secondary/30 blur-3xl rounded-full
                        animate-glow-pulse"></div>

            <img src="{{ asset('images/webdeve.png') }}"
                alt="Web Development"
                id="heroImage"
                class="relative z-10
                        w-full
                        max-w-md sm:max-w-lg md:max-w-xl xl:max-w-2xl
                        mx-auto
                        drop-shadow-[0_50px_100px_rgba(0,0,0,0.4)]
                        animate-float-live
                        transition-transform duration-300 ease-out">
        </div>

    </div>
</section>

{{-- ================= LAYANAN ================= --}}
<section id="layanan" class="max-w-7xl mx-auto px-6 py-24">
    <div class="text-center mb-16">
        <h2 class="text-3xl md:text-4xl font-bold">Layanan Kami</h2>
        <p class="mt-4 text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
            Pilih model yang paling sesuai dengan kebutuhan organisasi atau bisnis Anda.
        </p>
    </div>

    <div class="grid md:grid-cols-2 gap-8">
        {{-- SaaS Domain/Subdomain --}}
        <div class="rounded-3xl p-8 bg-white dark:bg-white/5
                    border border-gray-200 dark:border-white/10">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-2xl bg-brand/10 text-brand flex items-center justify-center">
                    <ion-icon name="globe-outline" class="text-2xl"></ion-icon>
                </div>
                <h3 class="font-bold text-xl">Aplikasi Berbasis Domain/Subdomain</h3>
            </div>

            <p class="mt-4 text-gray-600 dark:text-gray-400 text-sm">
                Cocok untuk sekolah/UMKM yang ingin langsung pakai. Anda mendaftar domain/subdomain,
                kami verifikasi, lalu aplikasi aktif dan siap digunakan.
            </p>

            <ul class="mt-6 space-y-2 text-sm text-gray-600 dark:text-gray-400">
                <li>✔ Setup cepat & siap pakai</li>
                <li>✔ Dikelola & diupdate oleh tim kami</li>
                <li>✔ Support & maintenance lebih mudah</li>
            </ul>
        </div>

        {{-- Buyout Source Code --}}
        <div class="rounded-3xl p-8 bg-white dark:bg-white/5
                    border border-gray-200 dark:border-white/10">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-2xl bg-secondary/10 text-secondary flex items-center justify-center">
                    <ion-icon name="code-slash-outline" class="text-2xl"></ion-icon>
                </div>
                <h3 class="font-bold text-xl">Beli Source Code (Beli Putus)</h3>
            </div>

            <p class="mt-4 text-gray-600 dark:text-gray-400 text-sm">
                Cocok untuk developer/agency/perusahaan IT yang ingin hosting sendiri dan mengelola sistem secara mandiri.
                Akses source code diberikan setelah pembayaran terverifikasi.
            </p>

            <ul class="mt-6 space-y-2 text-sm text-gray-600 dark:text-gray-400">
                <li>✔ Akses penuh & bebas modifikasi</li>
                <li>✔ Hosting & domain milik Anda</li>
                <li>✔ Cocok untuk kebutuhan custom</li>
            </ul>
        </div>
    </div>
</section>

{{-- ================= FLOW ================= --}}
<section id="flow" class="bg-gray-100 dark:bg-slate-900 py-24">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold">Alur Pendaftaran & Pembelian</h2>
            <p class="mt-4 text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                Berlaku untuk pendaftaran aplikasi berbasis domain maupun pembelian source code secara langsung.
            </p>
        </div>

        <div class="grid md:grid-cols-4 gap-8 text-center">
            @php
            $steps = [
            ['1','Pilih Produk/Layanan','Tentukan aplikasi (Sekolah/UMKM/dll) atau pilih paket source code.'],
            ['2','Daftar Domain/Subdomain','Isi data lembaga & domain/subdomain. Untuk source code, lanjut checkout.'],
            ['3','Verifikasi Admin / Pembayaran','Pendaftaran diverifikasi admin. Pembelian diverifikasi otomatis setelah bayar.'],
            ['4','Aktif & Akses','Aplikasi aktif (domain live) atau source code bisa diunduh dari member area.'],
            ];
            @endphp

            @foreach($steps as [$no,$title,$desc])
            <div>
                <div class="w-12 h-12 mx-auto rounded-full bg-brand text-white flex items-center justify-center font-bold">
                    {{ $no }}
                </div>
                <h3 class="mt-4 font-semibold">{{ $title }}</h3>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-2">{{ $desc }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= PRODUK ================= --}}
<div x-data="produkModal()" x-cloak>

    {{-- ================= PRODUK ================= --}}
    <section id="produk" class="max-w-7xl mx-auto px-6 py-24">
        {{-- HEADER --}}
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white">
                Produk Unggulan
            </h2>
            <p class="mt-4 text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                Aplikasi dan source code siap pakai untuk sekolah, UMKM, dan lembaga
                dengan berbagai pilihan model penggunaan.
            </p>
        </div>

        {{-- GRID PRODUK --}}
        <div class="grid md:grid-cols-3 gap-8">
    @foreach($produk as $item)

        @php
            $paketAktif = $item->paket->where('is_active', true);
            $hargaMulai = $paketAktif->min('harga');
            $jenisPaket = $paketAktif->pluck('jenis')->unique();
        @endphp

        <div
            class="group relative rounded-3xl border
                   bg-white dark:bg-slate-900
                   border-gray-200 dark:border-white/10
                   shadow-sm hover:shadow-xl
                   hover:-translate-y-1 transition
                   p-6 flex flex-col">

            {{-- HEADER --}}
            <div>
                <h3 class="font-bold text-lg text-gray-900 dark:text-white
                           group-hover:text-brand transition">
                    {{ $item->nama }}
                </h3>

                <p class="text-sm text-gray-600 dark:text-gray-400 mt-2">
                    {{ $item->deskripsi_singkat }}
                </p>
            </div>

            {{-- BADGE --}}
            <div class="mt-4 flex flex-wrap gap-2 text-xs">
                @if($item->kategori)
                    <span class="px-3 py-1 rounded-full
                                 bg-brand/10 text-brand">
                        {{ strtoupper($item->kategori) }}
                    </span>
                @endif

                @if($item->stack)
                    <span class="px-3 py-1 rounded-full
                                 bg-secondary/10 text-secondary">
                        {{ $item->stack }} {{ $item->versi_stack }}
                    </span>
                @endif

                @foreach($jenisPaket as $jenis)
                    <span class="px-3 py-1 rounded-full
                                 bg-gray-100 dark:bg-white/10
                                 text-gray-700 dark:text-gray-300">
                        {{ strtoupper($jenis) }}
                    </span>
                @endforeach
            </div>

            {{-- HARGA --}}
            <div class="mt-6">
                <div class="text-sm text-gray-500 dark:text-gray-400">
                    Harga mulai
                </div>
                <div class="text-2xl font-extrabold text-brand mt-1">
                    @if($hargaMulai)
                        Rp {{ number_format($hargaMulai, 0, ',', '.') }}
                    @else
                        Konsultasi
                    @endif
                </div>
            </div>

            {{-- CTA --}}
            <div class="mt-auto pt-8 grid grid-cols-2 gap-3">
                <a href="{{ route('member.products.show', $item->id) }}"
                   class="py-3 rounded-xl
                          border border-brand text-brand
                          hover:bg-brand hover:text-white
                          text-center transition">
                    Detail
                </a>

                <a href="https://wa.me/{{ company()->no_wa }}"
                   target="_blank"
                   class="py-3 rounded-xl
                          bg-secondary text-white
                          text-center hover:opacity-90 transition">
                    Konsultasi
                </a>
            </div>
        </div>

    @endforeach
</div>

    </section>


    {{-- MODAL --}}
    @include('front.components.produk-modal')

</div>

{{-- ================= LISENSI ================= --}}
<section class="max-w-7xl mx-auto px-6 py-24">
    <div class="grid md:grid-cols-2 gap-12 items-center">
        <div>
            <h2 class="text-3xl md:text-4xl font-bold">Lisensi & Hak Penggunaan</h2>
            <p class="mt-4 text-gray-600 dark:text-gray-400">
                Ketentuan penggunaan kami dibuat jelas untuk melindungi kedua belah pihak.
            </p>

            <ul class="mt-6 space-y-3 text-sm text-gray-600 dark:text-gray-400">
                <li>✔ Boleh digunakan untuk kebutuhan pribadi atau bisnis</li>
                <li>✔ Boleh dimodifikasi sesuai kebutuhan</li>
                <li>✔ Tidak diperbolehkan dijual ulang sebagai produk mentah</li>
                <li>✔ Lisensi berlaku per pembelian</li>
            </ul>

            <p class="mt-4 text-sm text-gray-500 dark:text-gray-400">
                Untuk aplikasi berbasis domain/subdomain, source code tidak diberikan dan dikelola penuh oleh sistem kami.
            </p>
        </div>

        <div class="rounded-3xl p-6 bg-white dark:bg-white/5 border border-gray-200 dark:border-white/10">
            <p class="text-sm text-gray-600 dark:text-gray-400">
                Untuk lisensi khusus (multi project, white-label, corporate, atau kebutuhan integrasi),
                silakan hubungi kami untuk diskusi lebih lanjut.
            </p>
        </div>
    </div>
</section>

{{-- ================= PREVIEW SOURCE CODE ================= --}}
<section class="bg-gray-100 dark:bg-slate-900 py-24">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold">Preview Struktur Source Code</h2>
            <p class="mt-4 text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                Struktur rapi, mudah dipahami, dan siap dikembangkan.
            </p>
        </div>

        <div class="max-w-3xl mx-auto rounded-3xl p-6 bg-white dark:bg-slate-950
                    border border-gray-200 dark:border-white/10 font-mono text-sm">
            <pre class="text-gray-700 dark:text-gray-300">
app/
 ├─ Http/Controllers/
 ├─ Models/
resources/
 ├─ views/front/
 ├─ views/member/
routes/
 ├─ web.php
 └─ member.php
database/
 ├─ migrations/
 └─ seeders/
</pre>
        </div>
    </div>
</section>

{{-- ================= TESTIMONI ================= --}}
<section class="max-w-7xl mx-auto px-6 py-24">
    <div class="text-center mb-16">
        <h2 class="text-3xl md:text-4xl font-bold">Apa Kata Klien Kami</h2>
        <p class="mt-4 text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
            Dipercaya oleh sekolah, UMKM, agency, dan developer untuk kebutuhan sistem digital mereka.
        </p>
    </div>

    <div class="grid md:grid-cols-3 gap-8">
        <div class="rounded-3xl p-6 bg-white dark:bg-white/5 border border-gray-200 dark:border-white/10">
            <p class="text-sm text-gray-600 dark:text-gray-400">
                “Kami pakai aplikasi sekolah berbasis subdomain. Pendaftarannya mudah, setelah diverifikasi admin langsung aktif.”
            </p>
            <div class="mt-4 font-semibold text-sm">Ahmad Fauzi</div>
            <div class="text-xs text-gray-500">Operator Sekolah</div>
        </div>

        <div class="rounded-3xl p-6 bg-white dark:bg-white/5 border border-gray-200 dark:border-white/10">
            <p class="text-sm text-gray-600 dark:text-gray-400">
                “Pembayaran otomatis bikin proses rapi. Klien bayar, akses langsung terbuka tanpa perlu admin follow up.”
            </p>
            <div class="mt-4 font-semibold text-sm">Rina Saputri</div>
            <div class="text-xs text-gray-500">Owner Digital Agency</div>
        </div>

        <div class="rounded-3xl p-6 bg-white dark:bg-white/5 border border-gray-200 dark:border-white/10">
            <p class="text-sm text-gray-600 dark:text-gray-400">
                “Beli putus source code-nya rapi. Struktur jelas dan mudah dikembangkan sesuai kebutuhan project.”
            </p>
            <div class="mt-4 font-semibold text-sm">Fajar Hidayat</div>
            <div class="text-xs text-gray-500">Software House</div>
        </div>
    </div>
</section>

{{-- ================= CTA ================= --}}
<section id="kontak" class="bg-gradient-to-br
                           from-gray-100 to-gray-200
                           dark:from-slate-900 dark:to-slate-950
                           py-24">
    <div class="max-w-4xl mx-auto px-6 text-center">
        <h2 class="text-3xl md:text-4xl font-bold">
            Siap Membawa Operasional Anda ke Level Digital?
        </h2>
        <p class="mt-5 text-gray-600 dark:text-gray-400">
            Konsultasi gratis untuk membantu Anda menemukan solusi digital yang paling tepat sesuai kebutuhan.
        </p>

        <div class="mt-10 flex flex-wrap justify-center gap-4">
            <a href="https://wa.me/{{ company()->no_wa }}"
                target="_blank"
                class="inline-flex items-center gap-2
                      bg-brand text-white px-10 py-5 rounded-2xl font-semibold
                      hover:opacity-90 transition">
                <ion-icon name="logo-whatsapp" class="text-xl"></ion-icon>
                Hubungi via WhatsApp
            </a>

            <a href="#produk"
                class="inline-flex items-center gap-2
                      bg-white dark:bg-white/5
                      border border-gray-300 dark:border-white/10
                      px-10 py-5 rounded-2xl font-semibold
                      hover:bg-gray-100 dark:hover:bg-white/10 transition">
                <ion-icon name="apps-outline" class="text-xl"></ion-icon>
                Lihat Produk
            </a>
        </div>
    </div>
</section>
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

        checkoutLink() {
            if (!this.selectedModel) return '#';

            // ⬇⬇⬇ INI LINK CHECKOUT ⬇⬇⬇
            return `/member/checkout/${this.produk.id}?model=${this.selectedModel}`;
        },

        // helper lain
        fiturList() {
            return this.produk.fitur
                ? this.produk.fitur.split('\n')
                : [];
        },

        label(m) {
            return {
                lepas: 'Beli Putus',
                bulanan: 'Lisensi Bulanan',
                tahunan: 'Lisensi Tahunan',
                subdomain: 'SaaS (Subdomain)',
                domain_kami: 'Domain & Hosting'
            }[m] ?? m;
        },

        format(n) {
            return new Intl.NumberFormat('id-ID').format(n);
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


@endsection