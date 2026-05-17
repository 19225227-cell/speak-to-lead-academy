<section id="home" class="hero-section relative flex min-h-screen items-center justify-center overflow-hidden">
    <canvas id="particles-canvas" class="absolute inset-0 z-0"></canvas>

    <div class="hero-orb hero-orb-1 absolute top-1/4 left-1/4 h-96 w-96 bg-gradient-to-br from-purple-600/40 to-blue-600/30"></div>
    <div class="hero-orb hero-orb-2 absolute bottom-1/4 right-1/4 h-80 w-80 bg-gradient-to-br from-stl-gold/30 to-orange-500/20"></div>

    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-stl-black/50 to-stl-black z-[1]"></div>

    <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-32 pb-20 text-center">
        <div class="hero-badge inline-flex items-center gap-2 rounded-full glass px-4 py-2 mb-8">
            <span class="h-2 w-2 rounded-full bg-stl-gold animate-pulse"></span>
            <span class="text-sm text-stl-gray">Indonesia's Premier Speaking Academy</span>
        </div>

        <h1 class="hero-headline font-display text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-extrabold leading-tight tracking-tight max-w-5xl mx-auto">
            Speak With <span class="text-gradient-gold">Confidence.</span><br>
            Lead With <span class="text-gradient-purple">Impact.</span>
        </h1>

        <p class="hero-sub mt-6 text-lg sm:text-xl text-stl-gray max-w-2xl mx-auto leading-relaxed">
            {{ config('stl.subtagline') }}
        </p>

        <div class="hero-cta mt-10 flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="#consultation" class="btn-gold rounded-full px-8 py-4 text-base w-full sm:w-auto">
                Join Now
            </a>
            <a href="#consultation" class="btn-outline rounded-full px-8 py-4 text-base w-full sm:w-auto">
                Free Consultation
            </a>
        </div>

        <div class="mt-16 flex flex-wrap items-center justify-center gap-8 text-sm text-stl-gray" data-aos="fade-up" data-aos-delay="400">
            <div class="flex items-center gap-2">
                <svg class="h-5 w-5 text-stl-gold" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <span>4.9 Rating</span>
            </div>
            <div class="h-4 w-px bg-white/10 hidden sm:block"></div>
            <span>10,000+ Alumni</span>
            <div class="h-4 w-px bg-white/10 hidden sm:block"></div>
            <span>150+ Corporate Partners</span>
        </div>
    </div>

    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 z-10 animate-bounce">
        <a href="#stats" class="text-stl-gray hover:text-stl-gold transition-colors">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
            </svg>
        </a>
    </div>
</section>
