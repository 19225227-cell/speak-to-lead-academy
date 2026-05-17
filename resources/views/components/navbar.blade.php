<nav id="navbar"
     x-data="{ open: false, scrolled: false }"
     x-init="window.addEventListener('scroll', () => scrolled = window.scrollY > 50)"
     :class="scrolled ? 'navbar-scrolled glass-strong' : 'bg-transparent'"
     class="fixed top-0 left-0 right-0 z-50 transition-all duration-500">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-20 items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-stl-gold to-amber-600 font-display text-sm font-bold text-stl-black transition-transform group-hover:scale-105">
                    STL
                </div>
                <div class="hidden sm:block">
                    <span class="font-display text-sm font-bold tracking-tight text-white">Speak To Lead</span>
                    <span class="block text-xs text-stl-gray">Academy</span>
                </div>
            </a>

            <div class="hidden items-center gap-8 lg:flex">
                <a href="#home" class="text-sm text-stl-gray transition-colors hover:text-stl-gold">Home</a>
                <a href="#programs" class="text-sm text-stl-gray transition-colors hover:text-stl-gold">Programs</a>
                <a href="#testimonials" class="text-sm text-stl-gray transition-colors hover:text-stl-gold">Testimonials</a>
                <a href="#about" class="text-sm text-stl-gray transition-colors hover:text-stl-gold">About</a>
                <a href="#contact" class="text-sm text-stl-gray transition-colors hover:text-stl-gold">Contact</a>
            </div>

            <div class="hidden items-center gap-4 lg:flex">
                <a href="#consultation" class="btn-gold rounded-full px-6 py-2.5 text-sm">
                    Join Program
                </a>
            </div>

            <button @click="open = !open" class="lg:hidden p-2 text-white" aria-label="Toggle menu">
                <svg x-show="!open" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg x-show="open" x-cloak class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div x-show="open"
             x-cloak
             x-transition
             class="lg:hidden pb-6">
            <div class="flex flex-col gap-4 glass rounded-2xl p-6 mt-2">
                <a href="#home" @click="open=false" class="text-stl-gray hover:text-stl-gold">Home</a>
                <a href="#programs" @click="open=false" class="text-stl-gray hover:text-stl-gold">Programs</a>
                <a href="#testimonials" @click="open=false" class="text-stl-gray hover:text-stl-gold">Testimonials</a>
                <a href="#about" @click="open=false" class="text-stl-gray hover:text-stl-gold">About</a>
                <a href="#contact" @click="open=false" class="text-stl-gray hover:text-stl-gold">Contact</a>
                <a href="#consultation" @click="open=false" class="btn-gold rounded-full px-6 py-3 text-center text-sm mt-2">Join Program</a>
            </div>
        </div>
    </div>
</nav>
