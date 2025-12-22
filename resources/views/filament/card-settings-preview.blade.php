@php
    $formState = $getLivewire()?->form->getState() ?? [];
    $templateId = $formState['template_id'] ?? null;
    $template = null;
    if ($templateId && is_numeric($templateId)) {
        $template = \App\Models\CardTemplate::find($templateId);
    }
@endphp

@if($template)
    <div class="flex gap-5 mt-3 items-center">
        <div>
            <div class="font-semibold text-gray-700 dark:text-gray-100 text-xs mb-1">Depan:</div>
            @if($template->front_image)
                <img src="{{ asset('storage/'.$template->front_image) }}"
                     class="w-36 h-24 object-cover rounded border shadow">
            @else
                <div class="w-36 h-24 flex items-center justify-center bg-gray-100 dark:bg-gray-800 text-gray-400 text-xs rounded border">Belum ada</div>
            @endif
        </div>
        <div>
            <div class="font-semibold text-gray-700 dark:text-gray-100 text-xs mb-1">Belakang:</div>
            @if($template->back_image)
                <img src="{{ asset('storage/'.$template->back_image) }}"
                     class="w-36 h-24 object-cover rounded border shadow">
            @else
                <div class="w-36 h-24 flex items-center justify-center bg-gray-100 dark:bg-gray-800 text-gray-400 text-xs rounded border">Belum ada</div>
            @endif
        </div>
    </div>
    @if($template->custom_html)
        <div class="mt-4">
            <div class="font-semibold text-gray-600 text-xs mb-2">Custom HTML Preview:</div>
            <div class="border p-2 rounded bg-gray-50 dark:bg-gray-900" style="font-size:11px; overflow:auto;">
                {!! \Illuminate\Support\Str::limit(strip_tags($template->custom_html), 300, '...') !!}
            </div>
        </div>
    @endif
@else
    <div class="text-xs text-gray-400 mt-3">Pilih template kartu untuk melihat preview...</div>
@endif
