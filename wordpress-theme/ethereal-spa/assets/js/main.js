// Initialize JS functionality
async function init() {
    // Header and Footer are loaded via PHP in WordPress


    // Initialize Scroll Effects (Sticky Nav) AFTER header load
    // Initialize Scroll Effects (Sticky Nav) AFTER header load
    const header = document.querySelector('.site-header');
    if (header) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });
    }

    // --- 1. Initialize Lenis (Smooth Scroll) ---
    const lenis = new Lenis({
        duration: 1.5,
        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        direction: 'vertical',
        gestureDirection: 'vertical',
        smooth: true,
        smoothTouch: false,
        touchMultiplier: 2,
    });

    // Loop
    function raf(time) {
        lenis.raf(time);
        requestAnimationFrame(raf);
    }
    requestAnimationFrame(raf);

    // --- 2. GSAP ScrollTrigger Setup ---
    gsap.registerPlugin(ScrollTrigger);

    // Horizontal Scroll Animation
    const track = document.querySelector(".treatments-wrapper");
    let mm = gsap.matchMedia();

    if (track) {
        mm.add("(min-width: 901px)", () => {
            function getScrollAmount() {
                if (!track) return 0;
                let trackWidth = track.scrollWidth;
                return -(trackWidth - window.innerWidth);
            }

            const tween = gsap.to(track, {
                x: getScrollAmount,
                duration: 3,
                ease: "none",
            });

            ScrollTrigger.create({
                trigger: ".treatments-section",
                start: "top top",
                end: () => `+=${Math.abs(getScrollAmount())}`,
                pin: true,
                animation: tween,
                scrub: 1,
                invalidateOnRefresh: true,
            });
        });
    }

    // Optional: Parallax for Hero Elements using GSAP too for smoother sync
    if (document.querySelector(".hero h1")) {
        gsap.to(".hero h1", {
            yPercent: 50,
            ease: "none",
            scrollTrigger: {
                trigger: ".hero",
                start: "top top",
                end: "bottom top",
                scrub: true
            }
        });
    }

    // --- 3. Team Carousel Logic ---
    const teamTrack = document.querySelector('.team-track');
    const teamPrev = document.getElementById('team-prev');
    const teamNext = document.getElementById('team-next');

    if (teamTrack && teamPrev && teamNext) {
        let currentPosition = 0;

        const moveSlide = (direction) => {
            const cards = document.querySelectorAll('.team-card');
            if (!cards.length) return;

            // Calculate dynamic width + gap
            const cardStyle = window.getComputedStyle(cards[0]);
            const trackStyle = window.getComputedStyle(teamTrack);
            const cardWidth = cards[0].offsetWidth;
            const gap = parseFloat(trackStyle.gap) || 32; // Default to 32px if fails
            const itemWidth = cardWidth + gap;

            // Calculate bounds
            const wrapperWidth = teamTrack.parentElement.offsetWidth;
            const trackWidth = teamTrack.scrollWidth;
            const maxScroll = -(trackWidth - wrapperWidth);

            if (direction === 'next') {
                currentPosition -= itemWidth;
                // Clamp to maxScroll
                if (currentPosition < maxScroll) currentPosition = maxScroll;
            } else {
                currentPosition += itemWidth;
                // Clamp to 0
                if (currentPosition > 0) currentPosition = 0;
            }

            // Animate
            gsap.to(teamTrack, {
                x: currentPosition,
                duration: 0.5,
                ease: "power2.out"
            });

            // Optional: Update button states
            teamPrev.style.opacity = currentPosition === 0 ? '0.5' : '1';
            teamPrev.style.pointerEvents = currentPosition === 0 ? 'none' : 'auto';

            teamNext.style.opacity = currentPosition <= maxScroll + 1 ? '0.5' : '1'; // +1 for rounding
            teamNext.style.pointerEvents = currentPosition <= maxScroll + 1 ? 'none' : 'auto';
        };

        teamNext.addEventListener('click', () => moveSlide('next'));
        teamPrev.addEventListener('click', () => moveSlide('prev'));

        // Initial button state
        teamPrev.style.opacity = '0.5';
        teamPrev.style.pointerEvents = 'none';

        // Handle Resize
        window.addEventListener('resize', () => {
            // Reset to 0 on resize to avoid layout bugs, or recalculate
            currentPosition = 0;
            gsap.set(teamTrack, { x: 0 });
            teamPrev.style.opacity = '0.5';
            teamNext.style.opacity = '1';
            teamPrev.style.pointerEvents = 'none';
            teamNext.style.pointerEvents = 'auto';
        });
    }
}

// Mobile Menu Logic
function initMobileMenu() {
    const mobileToggle = document.getElementById('mobile-menu-toggle');
    const mobileClose = document.getElementById('mobile-menu-close');
    const mobileOverlay = document.getElementById('mobile-menu-overlay');

    if (mobileToggle && mobileOverlay) {
        mobileToggle.addEventListener('click', () => {
            mobileOverlay.classList.add('active');
        });
    }

    if (mobileClose && mobileOverlay) {
        mobileClose.addEventListener('click', () => {
            mobileOverlay.classList.remove('active');
        });
    }

    // Close menu when clicking a link
    const mobileLinks = document.querySelectorAll('.mobile-nav-links a');
    mobileLinks.forEach(link => {
        link.addEventListener('click', () => {
            mobileOverlay.classList.remove('active');
        });
    });
}

// Run Initialization
init();
initMobileMenu();
