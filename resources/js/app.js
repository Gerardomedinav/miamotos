import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const prefersReducedMotion = () =>
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function initHeroSparkles() {
    const canvas = document.getElementById('magic-sparkles-canvas');
    const video = document.getElementById('hero-bg-video');
    const toggleBtn = document.getElementById('toggle-bg-motion');

    if (!canvas) return;

    const ctx = canvas.getContext('2d');
    if (!ctx) return;

    let animFrameId = null;
    let isTabVisible = !document.hidden;
    let userPaused = prefersReducedMotion();
    let pointer = { x: -9999, y: -9999 };

    const colors = [
        'rgba(253, 230, 138, 0.95)', // Gold 400
        'rgba(212, 175, 55, 0.9)',   // Gold 600
        'rgba(229, 231, 235, 0.85)', // Chrome 200
        'rgba(255, 255, 255, 0.95)', // Pure starlight
    ];

    const particles = Array.from({ length: 54 }, () => ({
        x: Math.random(),
        y: Math.random(),
        r: 1 + Math.random() * 2.4,
        vx: (Math.random() - 0.5) * 0.00045,
        vy: -0.00025 - Math.random() * 0.00055,
        twinkle: Math.random() * Math.PI * 2,
        twinkleSpeed: 0.02 + Math.random() * 0.04,
        color: colors[Math.floor(Math.random() * colors.length)],
        isStar: Math.random() > 0.68,
    }));

    function resize() {
        const dpr = Math.min(window.devicePixelRatio || 1, 2);
        canvas.width = window.innerWidth * dpr;
        canvas.height = window.innerHeight * dpr;
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    }

    function drawStar(cx, cy, radius, color, alpha) {
        ctx.save();
        ctx.globalAlpha = alpha;
        ctx.fillStyle = color;
        ctx.translate(cx, cy);
        ctx.beginPath();
        for (let i = 0; i < 4; i++) {
            const angle = (i * Math.PI) / 2;
            ctx.lineTo(Math.cos(angle) * radius * 2.4, Math.sin(angle) * radius * 2.4);
            ctx.lineTo(
                Math.cos(angle + Math.PI / 4) * radius * 0.65,
                Math.sin(angle + Math.PI / 4) * radius * 0.65
            );
        }
        ctx.closePath();
        ctx.fill();
        ctx.restore();
    }

    function render() {
        if (userPaused || !isTabVisible) {
            animFrameId = null;
            return;
        }

        const w = window.innerWidth;
        const h = window.innerHeight;
        const scrollOffset = prefersReducedMotion() ? 0 : (window.scrollY * 0.14);
        ctx.clearRect(0, 0, w, h);

        for (const p of particles) {
            p.x += p.vx;
            p.y += p.vy;
            p.twinkle += p.twinkleSpeed;

            if (p.y < -0.02) p.y = 1.02;
            if (p.x < -0.02) p.x = 1.02;
            if (p.x > 1.02) p.x = -0.02;

            let px = p.x * w;
            let py = ((p.y * h - scrollOffset * (0.5 + p.r * 0.35)) % h + h) % h;

            const dx = px - pointer.x;
            const dy = py - pointer.y;
            const dist = Math.hypot(dx, dy);
            if (dist < 130 && dist > 1) {
                const force = (130 - dist) / 130;
                px += (dx / dist) * force * 14;
                py += (dy / dist) * force * 14;
            }

            const alpha = 0.28 + 0.72 * (0.5 + 0.5 * Math.sin(p.twinkle));

            if (p.isStar) {
                drawStar(px, py, p.r, p.color, alpha);
            } else {
                ctx.save();
                ctx.globalAlpha = alpha;
                ctx.fillStyle = p.color;
                ctx.beginPath();
                ctx.arc(px, py, p.r, 0, Math.PI * 2);
                ctx.fill();
                ctx.restore();
            }
        }

        animFrameId = requestAnimationFrame(render);
    }

    function syncMotionState() {
        if (video) {
            if (userPaused) {
                video.pause();
            } else {
                video.play().catch(() => {});
            }
        }

        if (toggleBtn) {
            toggleBtn.setAttribute('aria-pressed', String(userPaused));
            const label = toggleBtn.querySelector('[data-motion-label]');
            if (label) {
                label.textContent = userPaused ? 'Reproducir fondo animado' : 'Pausar fondo animado';
            }
        }

        if (userPaused) {
            ctx.clearRect(0, 0, window.innerWidth, window.innerHeight);
            if (animFrameId) {
                cancelAnimationFrame(animFrameId);
                animFrameId = null;
            }
        } else if (isTabVisible && !animFrameId) {
            animFrameId = requestAnimationFrame(render);
        }
    }

    window.addEventListener('mousemove', (e) => {
        pointer.x = e.clientX;
        pointer.y = e.clientY;
    });

    document.addEventListener('mouseleave', () => {
        pointer.x = -9999;
        pointer.y = -9999;
    });

    document.addEventListener('visibilitychange', () => {
        isTabVisible = !document.hidden;
        syncMotionState();
    });

    if (toggleBtn) {
        toggleBtn.addEventListener('click', () => {
            userPaused = !userPaused;
            syncMotionState();
        });
    }

    window.addEventListener('resize', resize);
    resize();
    syncMotionState();
}

function initGsapReveals() {
    if (prefersReducedMotion()) return;

    const bgVideo = document.getElementById('hero-bg-video');
    const nebula = document.getElementById('parallax-nebula');
    const heroContent = document.getElementById('hero-content');
    const heroSection = document.getElementById('hero-section');

    if (bgVideo) {
        gsap.to(bgVideo, {
            yPercent: -6,
            scale: 1.14,
            ease: 'none',
            scrollTrigger: {
                trigger: document.body,
                start: 'top top',
                end: 'bottom bottom',
                scrub: 0.6,
            },
        });
    }

    if (nebula) {
        gsap.to(nebula, {
            yPercent: -12,
            ease: 'none',
            scrollTrigger: {
                trigger: document.body,
                start: 'top top',
                end: 'bottom bottom',
                scrub: 0.8,
            },
        });
    }

    if (heroContent && heroSection) {
        gsap.to(heroContent, {
            y: -48,
            opacity: 0.25,
            ease: 'none',
            scrollTrigger: {
                trigger: heroSection,
                start: 'top top',
                end: 'bottom top',
                scrub: 0.4,
            },
        });
    }

    gsap.utils.toArray('.gsap-reveal').forEach((el, idx) => {
        gsap.from(el, {
            y: 26,
            opacity: 0,
            duration: 0.65,
            delay: (idx % 4) * 0.07,
            ease: 'power3.out',
            scrollTrigger: {
                trigger: el,
                start: 'top 88%',
                once: true,
            },
        });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initHeroSparkles();
    initGsapReveals();
});
