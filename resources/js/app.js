import Alpine from 'alpinejs';
import Lenis from 'lenis';
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import AOS from 'aos';

gsap.registerPlugin(ScrollTrigger);
window.Alpine = Alpine;
window.gsap = gsap;
window.ScrollTrigger = ScrollTrigger;

// Page loader
const loader = document.getElementById('page-loader');
if (loader) {
    window.addEventListener('load', () => {
        setTimeout(() => loader.classList.add('loaded'), 800);
    });
    setTimeout(() => loader.classList.add('loaded'), 3000);
}

// Lenis smooth scroll
const lenis = new Lenis({
    duration: 1.2,
    easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
    smoothWheel: true,
});

lenis.on('scroll', ScrollTrigger.update);
gsap.ticker.add((time) => {
    lenis.raf(time * 1000);
});
gsap.ticker.lagSmoothing(0);

// AOS
AOS.init({
    duration: 800,
    easing: 'ease-out-cubic',
    once: true,
    offset: 80,
});

// Navbar scroll
const navbar = document.getElementById('navbar');
if (navbar) {
    lenis.on('scroll', ({ scroll }) => {
        if (scroll > 50) {
            navbar.classList.add('navbar-scrolled');
        } else {
            navbar.classList.remove('navbar-scrolled');
        }
    });
}

// Hero animations
gsap.from('.hero-headline', {
    y: 60,
    opacity: 0,
    duration: 1.2,
    delay: 0.3,
    ease: 'power3.out',
});

gsap.from('.hero-sub', {
    y: 40,
    opacity: 0,
    duration: 1,
    delay: 0.6,
    ease: 'power3.out',
});

gsap.from('.hero-cta', {
    y: 30,
    opacity: 0,
    duration: 0.8,
    delay: 0.9,
    stagger: 0.15,
    ease: 'power3.out',
});

gsap.from('.hero-badge', {
    scale: 0.8,
    opacity: 0,
    duration: 0.6,
    delay: 0.2,
    ease: 'back.out(1.7)',
});

// Parallax orbs
gsap.to('.hero-orb-1', {
    y: -80,
    scrollTrigger: { trigger: '.hero-section', start: 'top top', end: 'bottom top', scrub: 1 },
});

gsap.to('.hero-orb-2', {
    y: -120,
    scrollTrigger: { trigger: '.hero-section', start: 'top top', end: 'bottom top', scrub: 1.5 },
});

// Stats counter
document.querySelectorAll('[data-counter]').forEach((el) => {
    const target = el.dataset.counter;
    const suffix = el.dataset.suffix || '';
    ScrollTrigger.create({
        trigger: el,
        start: 'top 85%',
        onEnter: () => {
            const num = parseFloat(target.replace(/[^0-9.]/g, ''));
            if (isNaN(num)) {
                el.textContent = target;
                return;
            }
            const obj = { val: 0 };
            gsap.to(obj, {
                val: num,
                duration: 2,
                ease: 'power2.out',
                onUpdate: () => {
                    const formatted = target.includes('+')
                        ? Math.floor(obj.val).toLocaleString() + '+'
                        : target.includes('.')
                          ? obj.val.toFixed(1)
                          : Math.floor(obj.val).toLocaleString();
                    el.textContent = formatted + suffix;
                },
            });
        },
        once: true,
    });
});

// Program cards stagger
gsap.from('.program-card', {
    y: 60,
    opacity: 0,
    duration: 0.8,
    stagger: 0.12,
    ease: 'power3.out',
    scrollTrigger: {
        trigger: '#programs',
        start: 'top 75%',
    },
});

// Why section
gsap.from('.why-visual', {
    x: -60,
    opacity: 0,
    duration: 1,
    ease: 'power3.out',
    scrollTrigger: { trigger: '#why-us', start: 'top 70%' },
});

gsap.from('.why-benefit', {
    x: 40,
    opacity: 0,
    duration: 0.7,
    stagger: 0.15,
    ease: 'power3.out',
    scrollTrigger: { trigger: '#why-us', start: 'top 70%' },
});

// CTA section
gsap.from('.cta-content', {
    scale: 0.95,
    opacity: 0,
    duration: 1,
    ease: 'power3.out',
    scrollTrigger: { trigger: '#cta', start: 'top 80%' },
});

// Particles
const canvas = document.getElementById('particles-canvas');
if (canvas) {
    const ctx = canvas.getContext('2d');
    let particles = [];
    let w, h;

    function resize() {
        w = canvas.width = canvas.offsetWidth;
        h = canvas.height = canvas.offsetHeight;
    }

    function initParticles() {
        particles = [];
        const count = Math.min(80, Math.floor((w * h) / 15000));
        for (let i = 0; i < count; i++) {
            particles.push({
                x: Math.random() * w,
                y: Math.random() * h,
                r: Math.random() * 1.5 + 0.5,
                dx: (Math.random() - 0.5) * 0.3,
                dy: (Math.random() - 0.5) * 0.3,
                opacity: Math.random() * 0.5 + 0.1,
            });
        }
    }

    function draw() {
        ctx.clearRect(0, 0, w, h);
        particles.forEach((p) => {
            p.x += p.dx;
            p.y += p.dy;
            if (p.x < 0 || p.x > w) p.dx *= -1;
            if (p.y < 0 || p.y > h) p.dy *= -1;
            ctx.beginPath();
            ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
            ctx.fillStyle = `rgba(212, 175, 55, ${p.opacity})`;
            ctx.fill();
        });
        requestAnimationFrame(draw);
    }

    resize();
    initParticles();
    draw();
    window.addEventListener('resize', () => {
        resize();
        initParticles();
    });
}

// Cursor glow (desktop only)
if (window.matchMedia('(min-width: 1024px)').matches) {
    const glow = document.createElement('div');
    glow.className = 'cursor-glow';
    glow.id = 'cursor-glow';
    document.body.appendChild(glow);
    const el = document.getElementById('cursor-glow');
    if (el) {
        document.addEventListener('mousemove', (e) => {
            el.style.left = e.clientX + 'px';
            el.style.top = e.clientY + 'px';
        });
    }
}

// Smooth anchor scroll via Lenis
document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener('click', (e) => {
        const href = anchor.getAttribute('href');
        if (href === '#') return;
        const target = document.querySelector(href);
        if (target) {
            e.preventDefault();
            lenis.scrollTo(target, { offset: -80 });
        }
    });
});

Alpine.start();
