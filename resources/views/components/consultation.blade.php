<section id="consultation" class="section-padding border-t border-white/5">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-20">
            <div data-aos="fade-right">
                <span class="text-sm font-semibold uppercase tracking-widest text-stl-gold">Free Consultation</span>
                <h2 class="mt-4 font-display text-3xl sm:text-4xl font-bold">
                    Start Your <span class="text-gradient-purple">Transformation</span> Today
                </h2>
                <p class="mt-4 text-stl-gray leading-relaxed">
                    Book a free 30-minute consultation with our program advisors. We'll help you find the perfect program for your goals.
                </p>

                <div class="mt-8 space-y-4">
                    <div class="flex items-center gap-3 text-sm">
                        <svg class="h-5 w-5 text-stl-gold flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span class="text-stl-gray">{{ config('stl.email') }}</span>
                    </div>
                    <div class="flex items-center gap-3 text-sm">
                        <svg class="h-5 w-5 text-stl-gold flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        <span class="text-stl-gray">{{ config('stl.phone') }}</span>
                    </div>
                </div>
            </div>

            <form class="glass rounded-2xl p-8 space-y-5" data-aos="fade-left"
                  x-data="{ submitted: false }"
                  @submit.prevent="submitted = true">
                <div>
                    <label class="block text-sm font-medium mb-2">Full Name</label>
                    <input type="text" required
                           class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-sm focus:border-stl-gold focus:outline-none focus:ring-1 focus:ring-stl-gold transition-colors"
                           placeholder="Your name">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Email</label>
                    <input type="email" required
                           class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-sm focus:border-stl-gold focus:outline-none focus:ring-1 focus:ring-stl-gold transition-colors"
                           placeholder="you@email.com">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Phone / WhatsApp</label>
                    <input type="tel" required
                           class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-sm focus:border-stl-gold focus:outline-none focus:ring-1 focus:ring-stl-gold transition-colors"
                           placeholder="+62 8xx-xxxx-xxxx">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Program Interest</label>
                    <select class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-sm focus:border-stl-gold focus:outline-none focus:ring-1 focus:ring-stl-gold transition-colors text-stl-gray">
                        <option value="">Select a program</option>
                        @foreach(config('stl.programs') as $program)
                        <option value="{{ $program['title'] }}">{{ $program['title'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Message (optional)</label>
                    <textarea rows="3"
                              class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-sm focus:border-stl-gold focus:outline-none focus:ring-1 focus:ring-stl-gold transition-colors resize-none"
                              placeholder="Tell us about your goals..."></textarea>
                </div>
                <button type="submit" class="btn-gold w-full rounded-xl py-4 text-sm font-semibold" x-show="!submitted">
                    Book Free Consultation
                </button>
                <p x-show="submitted" x-cloak class="text-center text-stl-gold font-medium py-4">
                    Thank you! We'll contact you within 24 hours.
                </p>
            </form>
        </div>
    </div>
</section>
