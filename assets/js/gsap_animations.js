document.addEventListener('DOMContentLoaded', () => {
    // Ensure GSAP and ScrollTrigger are loaded
    if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') {
        console.error('GSAP or ScrollTrigger is not loaded.');
        return;
    }

    // --- Robust Animation Function ---
    const animateOnScroll = (selector, yOffset = 50, stagger = 0.2) => {
        const elements = gsap.utils.toArray(selector);
        if (elements.length === 0) return;

        // Set initial state
        gsap.set(elements, { autoAlpha: 0, y: yOffset });

        ScrollTrigger.batch(elements, {
            start: 'top 85%',
            once: true,
            onEnter: batch => {
                gsap.to(batch, {
                    autoAlpha: 1,
                    y: 0,
                    duration: 1.0,
                    ease: 'power3.out',
                    stagger: stagger,
                    onComplete: () => {
                        gsap.set(batch, { clearProps: 'all' });
                    }
                });
            }
        });
    };
    
    // --- Initial Load Animations (Hero & Navbar) ---
    const tl = gsap.timeline({
        onComplete: () => {
            gsap.set([
                '.navbar-brand', '.navbar-nav.mx-auto', '.navbar-nav:not(.mx-auto)',
                '.page-header .display-4', '.page-header .lead', 
                '.page-header p:not([class])', '.page-header .btn'
            ], { clearProps: 'all' });
        }
    });

    // Set initial state for timeline animations
    tl.set(['.navbar-brand', '.navbar-nav.mx-auto', '.navbar-nav:not(.mx-auto)'], { autoAlpha: 0, y: -30 })
      .set(['.page-header .display-4', '.page-header .lead', '.page-header p:not([class])'], { autoAlpha: 0, y: 50 })
      .set('.page-header .btn', { autoAlpha: 0, y: 20 });

    // Animate elements into view
    tl.to(['.navbar-brand', '.navbar-nav.mx-auto', '.navbar-nav:not(.mx-auto)'], {
        autoAlpha: 1,
        y: 0,
        duration: 1.0,
        ease: 'power3.out',
        stagger: 0.2
    }, 0)
    .to(['.page-header .display-4', '.page-header .lead', '.page-header p:not([class])'], {
        autoAlpha: 1,
        y: 0,
        duration: 1.2,
        ease: 'power3.out',
        stagger: 0.2
    }, 0.3)
    .to('.page-header .btn', {
        autoAlpha: 1,
        y: 0,
        duration: 1.0,
        ease: 'power3.out',
        stagger: 0.2
    }, '-=0.8');

    // --- Scroll-Triggered Animations ---
    animateOnScroll('.section-title');
    animateOnScroll('.featured-products-section .card');
    animateOnScroll('.why-choose-us-section .card');
    animateOnScroll('.cta-section .container');
    animateOnScroll('footer .row > div'); // Target footer columns for staggered animation
});
