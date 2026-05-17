@php
$icons = [
    'microphone' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/>',
    'crown' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 3l2 4 3-5 3 5 2-4 2 14H3L5 3z"/>',
    'building' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>',
    'sparkles' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>',
    'chat' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>',
    'globe' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>',
];
@endphp

<section id="programs" class="section-padding">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
            <span class="text-sm font-semibold uppercase tracking-widest text-stl-gold">Our Programs</span>
            <h2 class="mt-4 font-display text-3xl sm:text-4xl lg:text-5xl font-bold">
                Transform Your <span class="text-gradient-gold">Communication</span> Into Leadership
            </h2>
            <p class="mt-4 text-stl-gray text-lg">
                Choose from our curated programs designed for every stage of your speaking and leadership journey.
            </p>
        </div>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach(config('stl.programs') as $program)
            <article class="program-card glass rounded-2xl p-8 group cursor-pointer">
                <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-gradient-to-br {{ $program['gradient'] }} mb-6 transition-transform group-hover:scale-110">
                    <svg class="h-7 w-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        {!! $icons[$program['icon']] ?? $icons['microphone'] !!}
                    </svg>
                </div>
                <h3 class="font-display text-xl font-bold mb-3 group-hover:text-stl-gold transition-colors">
                    {{ $program['title'] }}
                </h3>
                <p class="text-stl-gray text-sm leading-relaxed mb-6">{{ $program['description'] }}</p>
                <a href="#consultation" class="inline-flex items-center gap-2 text-sm font-semibold text-stl-gold hover:gap-3 transition-all">
                    Learn More
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </article>
            @endforeach
        </div>
    </div>
</section>
