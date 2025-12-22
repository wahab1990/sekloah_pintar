<section id="unit" class="py-24 px-6 bg-gray-100 dark:bg-gray-800">
    <h2 class="text-3xl font-bold text-center mb-14">Unit Pendidikan</h2>

    <div class="grid md:grid-cols-4 gap-6 max-w-6xl mx-auto">
        @foreach($units as $unit)
        <div class="p-6 text-center bg-white dark:bg-gray-900 rounded-xl shadow">
            <h3 class="font-bold text-xl" style="color: var(--theme)">{{ $unit->name }}</h3>
            @if($unit->description)
                <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">
                    {{ $unit->description }}
                </p>
            @endif
        </div>
        @endforeach
    </div>
</section>
