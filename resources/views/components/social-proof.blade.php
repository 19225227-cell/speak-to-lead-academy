<section id="stats" class="section-padding border-y border-white/5 bg-stl-gray-dark/50">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 gap-8 md:grid-cols-4">
            @foreach(config('stl.stats') as $index => $stat)
            <div class="text-center" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                <p class="font-display text-3xl sm:text-4xl font-bold text-gradient-gold"
                   data-counter="{{ $stat['value'] }}">{{ $stat['value'] }}</p>
                <p class="mt-2 text-sm text-stl-gray">{{ $stat['label'] }}</p>
            </div>
            @endforeach
        </div>

        <div class="mt-16 overflow-hidden">
            <p class="text-center text-sm text-stl-gray mb-8 uppercase tracking-widest">Trusted by leading companies</p>
            <div class="relative">
                <div class="flex marquee-track w-max gap-12">
                    @foreach(array_merge(config('stl.partners'), config('stl.partners')) as $partner)
                    <span class="flex-shrink-0 font-display text-lg font-semibold text-white/20 hover:text-white/40 transition-colors px-8">
                        {{ $partner }}
                    </span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
