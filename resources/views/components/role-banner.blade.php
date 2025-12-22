@if(auth()->check())
<div
    class="text-center py-1.5 text-sm font-medium transition-colors duration-300
           bg-gray-100 text-gray-700 
           dark:bg-gray-800 dark:text-gray-200">
    Login sebagai: {{ ucfirst(auth()->user()->role) }}
    @if(auth()->user()->lembaga)
    — {{ auth()->user()->lembaga->nama }}
    @endif
</div>

@endif