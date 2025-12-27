@extends('layouts.front')

@section('content')
<section class="max-w-3xl mx-auto px-6 py-24">

    {{-- HEADER --}}
    <div class="text-center mb-12">
        <h1 class="text-3xl md:text-4xl font-bold">
            Daftarkan Aplikasi Anda
        </h1>
        <p class="mt-4 text-gray-600 dark:text-gray-400">
            Daftarkan aplikasi berbasis domain / subdomain atau ajukan pembelian
            source code. Semua pendaftaran akan diverifikasi oleh admin.
        </p>
    </div>

    {{-- FORM --}}
    <form method="POST"
          action="{{ route('app.register.store') }}"
          class="rounded-3xl p-8
                 bg-white dark:bg-white/5
                 border border-gray-200 dark:border-white/10
                 space-y-6">
        @csrf

        {{-- PRODUK --}}
        <div>
            <label class="text-sm font-medium">
                Pilih Produk
            </label>
            <select name="produk_id" required
                    class="mt-2 w-full rounded-xl
                           bg-gray-100 dark:bg-slate-950
                           border border-gray-300 dark:border-white/10
                           px-4 py-3">
                <option value="">-- Pilih Produk --</option>
                @foreach($produk as $item)
                    <option value="{{ $item->id }}">
                        {{ $item->nama }}
                        ({{ strtoupper($item->tipe_produk) }})
                    </option>
                @endforeach
            </select>
            <p class="text-xs text-gray-500 mt-1">
                Produk ini akan menentukan jenis aplikasi atau source code yang Anda gunakan.
            </p>
        </div>

        {{-- NAMA INSTANSI --}}
        <div>
            <label class="text-sm font-medium">
                Nama Instansi / Usaha
            </label>
            <input name="nama_instansi"
                   required
                   placeholder="Contoh: SMK Negeri 1 / Toko Jaya Abadi"
                   class="mt-2 w-full rounded-xl
                          bg-gray-100 dark:bg-slate-950
                          border border-gray-300 dark:border-white/10
                          px-4 py-3">
        </div>

        {{-- JENIS INSTANSI --}}
        <div>
            <label class="text-sm font-medium">
                Jenis Instansi
            </label>
            <select name="jenis_instansi" required
                    class="mt-2 w-full rounded-xl
                           bg-gray-100 dark:bg-slate-950
                           border border-gray-300 dark:border-white/10
                           px-4 py-3">
                <option value="sekolah">Sekolah</option>
                <option value="pesantren">Pesantren</option>
                <option value="umkm">UMKM / Usaha</option>
                <option value="yayasan">Yayasan</option>
                <option value="lainnya">Lainnya</option>
            </select>
        </div>

        {{-- MODEL LAYANAN --}}
        <div>
            <label class="text-sm font-medium">
                Model Layanan
            </label>
            <select name="model_layanan" required
                    class="mt-2 w-full rounded-xl
                           bg-gray-100 dark:bg-slate-950
                           border border-gray-300 dark:border-white/10
                           px-4 py-3">
                <option value="saas">
                    Aplikasi Domain / Subdomain (Dikelola Kami)
                </option>
                <option value="source_code">
                    Beli Source Code (Putus)
                </option>
            </select>
            <p class="text-xs text-gray-500 mt-1">
                Pilih SaaS jika ingin langsung pakai, atau beli putus jika ingin kelola sendiri.
            </p>
        </div>

        {{-- DOMAIN --}}
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="text-sm font-medium">
                    Domain Sendiri (opsional)
                </label>
                <input name="domain"
                       placeholder="contoh: sekolahku.sch.id"
                       class="mt-2 w-full rounded-xl
                              bg-gray-100 dark:bg-slate-950
                              border border-gray-300 dark:border-white/10
                              px-4 py-3">
                <p class="text-xs text-gray-500 mt-1">
                    Isi jika sudah memiliki domain sendiri.
                </p>
            </div>

            <div>
                <label class="text-sm font-medium">
                    Subdomain dari Kami (opsional)
                </label>
                <input name="subdomain"
                       placeholder="contoh: sekolahku.aplikasi.id"
                       class="mt-2 w-full rounded-xl
                              bg-gray-100 dark:bg-slate-950
                              border border-gray-300 dark:border-white/10
                              px-4 py-3">
                <p class="text-xs text-gray-500 mt-1">
                    Kosongkan jika menggunakan domain sendiri.
                </p>
            </div>
        </div>

        {{-- INFO --}}
        <div class="rounded-2xl p-4
                    bg-gray-100 dark:bg-slate-900
                    text-sm text-gray-600 dark:text-gray-400">
            <strong>Catatan:</strong>
            <ul class="list-disc ml-5 mt-2 space-y-1">
                <li>Pendaftaran akan ditinjau oleh admin sebelum aplikasi aktif.</li>
                <li>Untuk model SaaS, source code tidak diberikan.</li>
                <li>Untuk beli putus, akses source code diberikan setelah disetujui.</li>
            </ul>
        </div>

        {{-- SUBMIT --}}
        <button type="submit"
                class="w-full mt-6 py-4 rounded-2xl
                       bg-brand text-white font-semibold
                       hover:opacity-90 transition">
            Kirim Pendaftaran
        </button>
    </form>

</section>
@endsection
