@if ($getRecord() && $getRecord()->logo)
    <div class="p-3 bg-gray-50 rounded-lg border text-center">
        <img src="{{ asset('storage/' . $getRecord()->logo) }}" 
             alt="Logo Yayasan" 
             class="mx-auto rounded-full h-24 w-24 object-contain mb-2">
        <p class="text-sm text-gray-600">Pratinjau Logo</p>
    </div>
@else
    <div class="text-gray-500 text-sm italic">
        Belum ada logo yang diunggah.
    </div>
@endif
