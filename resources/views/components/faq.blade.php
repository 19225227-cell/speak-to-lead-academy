<section class="section-padding bg-stl-gray-dark/20">
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12" data-aos="fade-up">
            <span class="text-sm font-semibold uppercase tracking-widest text-stl-gold">FAQ</span>
            <h2 class="mt-4 font-display text-3xl sm:text-4xl font-bold">Frequently Asked Questions</h2>
        </div>

        <div class="space-y-4" x-data="{ open: null }">
            @foreach(config('stl.faqs') as $index => $faq)
            <div class="glass rounded-xl overflow-hidden" data-aos="fade-up" data-aos-delay="{{ $index * 50 }}">
                <button @click="open = open === {{ $index }} ? null : {{ $index }}"
                        class="w-full flex items-center justify-between px-6 py-5 text-left">
                    <span class="font-display font-semibold pr-4">{{ $faq['q'] }}</span>
                    <svg class="h-5 w-5 text-stl-gold flex-shrink-0 transition-transform"
                         :class="open === {{ $index }} && 'rotate-180'"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div class="faq-content px-6" :class="open === {{ $index }} && 'open'">
                    <p class="pb-5 text-sm text-stl-gray leading-relaxed">{{ $faq['a'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
