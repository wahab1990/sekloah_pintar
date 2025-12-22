{{-- ========== LAYOUT MOBILE ========== --}}
<div class="block md:hidden">
    @include('guru.layouts.mobile') {{-- versi seperti ortu --}}
</div>

{{-- ========== LAYOUT DESKTOP/TABLET ========== --}}
<div class="hidden md:block">
    @include('guru.layouts.desktop') {{-- versi yang kamu kirim --}}
</div>
