<nav class="text-sm mb-6 text-gray-600 dark:text-gray-300" aria-label="Breadcrumb">
    <ol class="flex items-center gap-2">
        <li>
            <a href="/" class="hover:text-[var(--theme)]">Home</a>
        </li>
        <li>›</li>

        <li>
            <a href="{{ route('pengumuman.index') }}" class="hover:text-[var(--theme)]">Pengumuman</a>
        </li>

        @isset($title)
            <li>›</li>
            <li class="opacity-70">{{ $title }}</li>
        @endisset
    </ol>
</nav>
