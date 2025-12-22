<section id="video" class="py-24 px-6 bg-white dark:bg-gray-900">
    <h2 class="text-3xl font-bold text-center mb-8" style="color:var(--theme)">
        {{ $fp->video_title ?? 'Video Profil Pesantren' }}
    </h2>

    <div class="max-w-4xl mx-auto rounded-xl overflow-hidden shadow-lg aspect-video">
        <iframe class="w-full h-full"
            src="{{ $fp->video_url }}"
            frameborder="0"
            allowfullscreen></iframe>
    </div>
</section>
