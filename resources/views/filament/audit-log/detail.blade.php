@php
    // Ambil state dari ViewEntry (isi kolom "detail")
    $raw = $getState();

    // Normalisasi ke array:
    if (is_string($raw)) {
        // Kalau masih string JSON, decode dulu
        $data = json_decode($raw, true) ?? [];
    } elseif (is_array($raw)) {
        $data = $raw;
    } elseif ($raw instanceof \Illuminate\Contracts\Support\Arrayable) {
        $data = $raw->toArray();
    } else {
        $data = [];
    }
@endphp

<x-filament::section heading="Detail Perubahan">
    <div class="space-y-3 text-sm">

        {{-- UPDATE: hanya field "changed" --}}
        @if(isset($data['changed']) && is_array($data['changed']) && count($data['changed']) > 0)
            <table class="w-full text-xs border rounded overflow-hidden">
                <thead class="bg-gray-200 dark:bg-gray-700 text-left">
                    <tr>
                        <th class="p-2">Field</th>
                        <th class="p-2 text-red-600">Lama</th>
                        <th class="p-2"></th>
                        <th class="p-2 text-green-600">Baru</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data['changed'] as $field => $values)
                        <tr class="border-t">
                            <td class="p-2 font-medium">{{ $field }}</td>
                            <td class="p-2 text-red-600">{{ $values['old'] }}</td>
                            <td class="p-2 text-center">→</td>
                            <td class="p-2 text-green-600">{{ $values['new'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        {{-- CREATE: data baru penuh --}}
        @if(isset($data['new']) && is_array($data['new']))
            <p class="font-medium">Data Baru:</p>
            <pre class="bg-green-50 dark:bg-green-950 p-3 rounded text-xs overflow-auto border border-green-300 dark:border-green-700">
{{ json_encode($data['new'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}
            </pre>
        @endif

        {{-- DELETE: data lama penuh --}}
        @if(isset($data['old']) && is_array($data['old']))
            <p class="font-medium">Data Sebelum Dihapus:</p>
            <pre class="bg-red-50 dark:bg-red-950 p-3 rounded text-xs overflow-auto border border-red-300 dark:border-red-700">
{{ json_encode($data['old'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}
            </pre>
        @endif

        {{-- Tidak ada apapun yang bisa ditampilkan --}}
        @if(
            !isset($data['changed']) &&
            !isset($data['new']) &&
            !isset($data['old'])
        )
            <p class="text-xs italic text-gray-500 text-center">
                Tidak ada detail perubahan yang dapat ditampilkan.
            </p>
        @endif

    </div>
</x-filament::section>
