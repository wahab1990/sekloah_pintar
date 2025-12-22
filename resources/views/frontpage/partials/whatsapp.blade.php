@if($fp?->show_whatsapp_chat && $waNumberClean)
<a href="https://wa.me/{{ $setting->telepon ?? '-' }}?text={{ urlencode($waText) }}"
    class="fixed bottom-5 right-5 z-50 flex items-center gap-2 px-4 py-3 rounded-full shadow-lg
           bg-green-500 text-white font-semibold hover:bg-green-600 transition">
    <ion-icon name="logo-whatsapp" class="text-2xl"></ion-icon>
    <span class="hidden sm:inline">Chat Kami</span>
</a>
@endif
