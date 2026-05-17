<section id="why-us" class="section-padding overflow-hidden">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-20 items-center">
            <div class="why-visual relative" data-aos="fade-right">
                <div class="relative aspect-[4/5] rounded-3xl overflow-hidden glass-strong">
                    <div class="absolute inset-0 bg-gradient-to-br from-purple-900/40 via-stl-black to-stl-gold/20"></div>
                    <div class="absolute inset-0 flex flex-col items-center justify-center p-8 text-center">
                        <div class="w-24 h-24 rounded-full bg-gradient-to-br from-stl-gold to-amber-600 flex items-center justify-center mb-6 shadow-2xl shadow-stl-gold/20">
                            <svg class="h-12 w-12 text-stl-black" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 14c1.66 0 3-1.34 3-3V5c0-1.66-1.34-3-3-3S9 3.34 9 5v6c0 1.66 1.34 3 3 3z"/>
                                <path d="M17 11c0 2.76-2.24 5-5 5s-5-2.24-5-5H5c0 3.53 2.61 6.43 6 6.92V21h2v-3.08c3.39-.49 6-3.39 6-6.92h-2z"/>
                            </svg>
                        </div>
                        <p class="font-display text-2xl font-bold">Your Voice.<br>Your Leadership.</p>
                        <p class="mt-2 text-stl-gray text-sm">Premium training experience</p>
                    </div>
                    <div class="absolute top-6 right-6 glass rounded-xl px-4 py-3 text-sm">
                        <span class="text-stl-gold font-bold">98%</span>
                        <span class="text-stl-gray ml-1">Success Rate</span>
                    </div>
                    <div class="absolute bottom-6 left-6 glass rounded-xl px-4 py-3 text-sm">
                        <span class="text-stl-gold font-bold">Live</span>
                        <span class="text-stl-gray ml-1">Coaching Sessions</span>
                    </div>
                </div>
            </div>

            <div>
                <span class="text-sm font-semibold uppercase tracking-widest text-stl-gold" data-aos="fade-left">Why Choose Us</span>
                <h2 class="mt-4 font-display text-3xl sm:text-4xl font-bold" data-aos="fade-left">
                    The Academy That Builds <span class="text-gradient-purple">Real Leaders</span>
                </h2>
                <p class="mt-4 text-stl-gray leading-relaxed" data-aos="fade-left">
                    We combine world-class curriculum with hands-on practice, expert mentorship, and a community of ambitious professionals.
                </p>

                <div class="mt-10 space-y-6">
                    @foreach(config('stl.benefits') as $benefit)
                    <div class="why-benefit flex gap-4 group">
                        <div class="flex-shrink-0 h-12 w-12 rounded-xl bg-stl-gold/10 flex items-center justify-center group-hover:bg-stl-gold/20 transition-colors">
                            <svg class="h-6 w-6 text-stl-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-display font-semibold text-lg">{{ $benefit['title'] }}</h3>
                            <p class="mt-1 text-sm text-stl-gray">{{ $benefit['description'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
