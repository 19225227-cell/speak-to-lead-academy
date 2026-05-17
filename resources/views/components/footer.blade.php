<footer id="contact" class="border-t border-white/5 bg-stl-gray-dark/50 pt-16 pb-8">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-12 sm:grid-cols-2 lg:grid-cols-4">
            <div class="lg:col-span-1">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-stl-gold to-amber-600 font-display text-sm font-bold text-stl-black">
                        STL
                    </div>
                    <div>
                        <span class="font-display text-sm font-bold">Speak To Lead</span>
                        <span class="block text-xs text-stl-gray">Academy</span>
                    </div>
                </a>
                <p class="mt-4 text-sm text-stl-gray leading-relaxed">
                    Transform your communication skills into leadership power. Indonesia's premier public speaking academy.
                </p>
                <div class="mt-6 flex gap-4">
                    @foreach(config('stl.social') as $platform => $url)
                    <a href="{{ $url }}" target="_blank" rel="noopener"
                       class="h-10 w-10 rounded-full glass flex items-center justify-center text-stl-gray hover:text-stl-gold hover:border-stl-gold/30 transition-all"
                       aria-label="{{ ucfirst($platform) }}">
                        <span class="text-xs font-bold uppercase">{{ substr($platform, 0, 2) }}</span>
                    </a>
                    @endforeach
                </div>
            </div>

            <div>
                <h4 class="font-display font-semibold mb-4">Quick Links</h4>
                <ul class="space-y-3 text-sm text-stl-gray">
                    <li><a href="#home" class="hover:text-stl-gold transition-colors">Home</a></li>
                    <li><a href="#programs" class="hover:text-stl-gold transition-colors">Programs</a></li>
                    <li><a href="#testimonials" class="hover:text-stl-gold transition-colors">Testimonials</a></li>
                    <li><a href="#about" class="hover:text-stl-gold transition-colors">About</a></li>
                    <li><a href="#consultation" class="hover:text-stl-gold transition-colors">Consultation</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-display font-semibold mb-4">Programs</h4>
                <ul class="space-y-3 text-sm text-stl-gray">
                    @foreach(array_slice(config('stl.programs'), 0, 4) as $program)
                    <li><a href="#programs" class="hover:text-stl-gold transition-colors">{{ $program['title'] }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h4 class="font-display font-semibold mb-4">Contact</h4>
                <ul class="space-y-3 text-sm text-stl-gray">
                    <li>{{ config('stl.email') }}</li>
                    <li>{{ config('stl.phone') }}</li>
                    <li>{{ config('stl.address') }}</li>
                </ul>

                <div class="mt-6">
                    <p class="text-sm font-medium mb-2">Newsletter</p>
                    <form class="flex gap-2" x-data="{ subscribed: false }" @submit.prevent="subscribed = true">
                        <input type="email" required placeholder="Your email"
                               class="flex-1 rounded-lg bg-white/5 border border-white/10 px-3 py-2 text-sm focus:border-stl-gold focus:outline-none">
                        <button type="submit" class="btn-gold rounded-lg px-4 py-2 text-sm">Join</button>
                    </form>
                    <p x-show="subscribed" x-cloak class="text-xs text-stl-gold mt-2">Subscribed successfully!</p>
                </div>
            </div>
        </div>

        <div class="mt-12 pt-8 border-t border-white/5 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-stl-gray">
            <p>&copy; {{ date('Y') }} {{ config('stl.name') }}. All rights reserved.</p>
            <p>Built with passion for leaders who speak.</p>
        </div>
    </div>
</footer>
