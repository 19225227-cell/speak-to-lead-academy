<section id="testimonials" class="section-padding bg-stl-gray-dark/30">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8"
         x-data="{ active: 0, total: {{ count(config('stl.testimonials')) }} }"
         x-init="setInterval(() => active = (active + 1) % total, 6000)">
        <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
            <span class="text-sm font-semibold uppercase tracking-widest text-stl-gold">Testimonials</span>
            <h2 class="mt-4 font-display text-3xl sm:text-4xl font-bold">
                Real Stories, <span class="text-gradient-gold">Real Transformation</span>
            </h2>
        </div>

        <div class="relative max-w-4xl mx-auto">
            @foreach(config('stl.testimonials') as $index => $testimonial)
            <div x-show="active === {{ $index }}"
                 x-transition:enter="transition ease-out duration-500"
                 x-transition:enter-start="opacity-0 translate-y-4"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="glass-strong rounded-3xl p-8 sm:p-12">
                <div class="flex gap-1 mb-6">
                    @for($i = 0; $i < $testimonial['rating']; $i++)
                    <svg class="h-5 w-5 text-stl-gold" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    @endfor
                </div>

                <blockquote class="text-lg sm:text-xl leading-relaxed text-white/90">
                    "{{ $testimonial['quote'] }}"
                </blockquote>

                <div class="mt-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">
                    <div class="flex items-center gap-4">
                        <div class="h-14 w-14 rounded-full bg-gradient-to-br from-purple-500 to-blue-600 flex items-center justify-center font-display font-bold text-lg">
                            {{ substr($testimonial['name'], 0, 1) }}
                        </div>
                        <div>
                            <p class="font-display font-semibold">{{ $testimonial['name'] }}</p>
                            <p class="text-sm text-stl-gray">{{ $testimonial['role'] }}</p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <div class="glass rounded-xl px-4 py-2 text-center">
                            <p class="text-xs text-stl-gray uppercase">Before</p>
                            <p class="text-sm font-medium text-red-400/80">{{ $testimonial['before'] }}</p>
                        </div>
                        <div class="flex items-center text-stl-gold">→</div>
                        <div class="glass rounded-xl px-4 py-2 text-center">
                            <p class="text-xs text-stl-gray uppercase">After</p>
                            <p class="text-sm font-medium text-green-400/80">{{ $testimonial['after'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach

            <div class="flex justify-center gap-2 mt-8">
                @foreach(config('stl.testimonials') as $index => $t)
                <button @click="active = {{ $index }}"
                        :class="active === {{ $index }} ? 'bg-stl-gold w-8' : 'bg-white/20 w-2'"
                        class="h-2 rounded-full transition-all duration-300"
                        aria-label="Testimonial {{ $index + 1 }}"></button>
                @endforeach
            </div>
        </div>
    </div>
</section>
