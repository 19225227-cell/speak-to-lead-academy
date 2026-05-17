<section id="about" class="section-padding">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
            <span class="text-sm font-semibold uppercase tracking-widest text-stl-gold">Expert Mentors</span>
            <h2 class="mt-4 font-display text-3xl sm:text-4xl font-bold">
                Learn From <span class="text-gradient-gold">Industry Leaders</span>
            </h2>
            <p class="mt-4 text-stl-gray text-lg">
                Our coaches have trained executives, entrepreneurs, and professionals at the world's top organizations.
            </p>
        </div>

        <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
            @foreach(config('stl.mentors') as $index => $mentor)
            <article class="glass rounded-2xl p-8 text-center group hover:border-stl-gold/30 transition-all duration-300"
                     data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                <div class="mx-auto h-24 w-24 rounded-full bg-gradient-to-br from-purple-600 to-blue-600 flex items-center justify-center font-display text-2xl font-bold mb-6 group-hover:scale-105 transition-transform">
                    {{ $mentor['initials'] }}
                </div>
                <h3 class="font-display text-xl font-bold">{{ $mentor['name'] }}</h3>
                <p class="text-stl-gold text-sm mt-1">{{ $mentor['role'] }}</p>
                <p class="text-stl-gray text-sm mt-2">{{ $mentor['experience'] }} experience</p>
                <ul class="mt-6 space-y-2">
                    @foreach($mentor['achievements'] as $achievement)
                    <li class="text-xs text-stl-gray flex items-center justify-center gap-2">
                        <span class="h-1 w-1 rounded-full bg-stl-gold"></span>
                        {{ $achievement }}
                    </li>
                    @endforeach
                </ul>
            </article>
            @endforeach
        </div>
    </div>
</section>
