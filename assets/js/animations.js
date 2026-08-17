/**
 * Crispy Chicken - Global GSAP Micro-Animations Module
 */
document.addEventListener('DOMContentLoaded', () => {
    if (typeof gsap === 'undefined') return;

    // ================= 1. HERO BANNER ANIMATION =================
    const heroSection = document.querySelector('section.h-\\[80vh\\]');
    if (heroSection) {
        const bg = heroSection.querySelector('.bg-cover');
        const title = heroSection.querySelector('h1');
        const subtitle = heroSection.querySelector('p');
        const cta = heroSection.querySelector('a');

        const heroTl = gsap.timeline({ defaults: { ease: 'power3.out' } });

        if (bg) {
            heroTl.fromTo(bg, 
                { scale: 1.08, opacity: 0.4 }, 
                { scale: 1, opacity: 1, duration: 1.6, ease: 'power2.out' }, 
                0
            );
        }

        if (title) {
            heroTl.fromTo(title,
                { opacity: 0, y: 35 },
                { opacity: 1, y: 0, duration: 0.9 },
                0.2
            );
        }

        if (subtitle) {
            heroTl.fromTo(subtitle,
                { opacity: 0, y: 25 },
                { opacity: 1, y: 0, duration: 0.8 },
                0.4
            );
        }

        if (cta) {
            heroTl.fromTo(cta,
                { opacity: 0, scale: 0.85, y: 15 },
                { opacity: 1, scale: 1, y: 0, duration: 0.7, ease: 'back.out(1.6)' },
                0.6
            );
        }
    }

    // ================= 2. FLUID GSAP SMOOTH SCROLL FOR ANCHOR BUTTONS =================
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const targetId = this.getAttribute('href');
            if (!targetId || targetId === '#') return;

            const targetEl = document.querySelector(targetId);
            if (targetEl) {
                e.preventDefault();

                // Compensate for sticky navbar height
                const headerOffset = window.innerWidth < 768 ? 70 : 90;
                const targetPos = targetEl.getBoundingClientRect().top + window.pageYOffset - headerOffset;

                // Animate smoothly using GSAP tween
                const scrollObj = { y: window.pageYOffset };
                gsap.to(scrollObj, {
                    y: targetPos,
                    duration: 1.2,
                    ease: 'power3.inOut',
                    onUpdate: () => {
                        window.scrollTo(0, scrollObj.y);
                    }
                });
            }
        });
    });

    // ================= 3. CART BADGE BOUNCE ON ADD =================
    window.addEventListener('crispy:cart-updated', () => {
        const badges = document.querySelectorAll('.cart-count-badge');
        badges.forEach(badge => {
            gsap.fromTo(badge, 
                { scale: 1.6, rotation: -10 }, 
                { scale: 1, rotation: 0, duration: 0.45, ease: 'elastic.out(1.2, 0.4)' }
            );
        });
    });

    // ================= 4. CATEGORY TABS & FILTER ANIMATION =================
    const filterTabs = document.querySelectorAll('[data-category-filter]');
    const categorySections = document.querySelectorAll('[data-category-section]');

    filterTabs.forEach(tab => {
        tab.addEventListener('click', () => {
            const targetCat = tab.dataset.categoryFilter;

            // Micro-pulse on tab click
            gsap.fromTo(tab, { scale: 0.92 }, { scale: 1, duration: 0.25, ease: 'power2.out' });

            // Update tab styles
            filterTabs.forEach(t => {
                t.classList.remove('bg-primary', 'text-on-primary');
                t.classList.add('bg-surface-bright', 'border', 'border-outline-variant', 'text-on-surface-variant');
            });
            tab.classList.remove('bg-surface-bright', 'border', 'border-outline-variant', 'text-on-surface-variant');
            tab.classList.add('bg-primary', 'text-on-primary');

            // Animate category sections
            categorySections.forEach(section => {
                const secCat = section.dataset.categorySection;
                if (targetCat === 'all' || targetCat === secCat) {
                    section.style.display = '';
                    gsap.fromTo(section, 
                        { opacity: 0, y: 20, scale: 0.98 }, 
                        { opacity: 1, y: 0, scale: 1, duration: 0.4, ease: 'power2.out' }
                    );
                } else {
                    section.style.display = 'none';
                }
            });
        });
    });

    // ================= 5. SCROLL REVEAL (IntersectionObserver + GSAP) =================
    const revealElements = document.querySelectorAll('.ambient-shadow, [data-category-section], .success-card');
    
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    gsap.fromTo(entry.target, 
                        { opacity: 0, y: 25 }, 
                        { opacity: 1, y: 0, duration: 0.6, ease: 'power3.out' }
                    );
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        revealElements.forEach(el => {
            el.style.opacity = '0';
            observer.observe(el);
        });
    }

    // ================= 6. AUTH PAGES SMOOTH REVEAL =================
    const loginCard = document.querySelector('#crispy-login-form')?.closest('div');
    const registerCard = document.querySelector('#crispy-register-form')?.closest('div');

    if (loginCard) {
        gsap.fromTo(loginCard, 
            { opacity: 0, y: 30, scale: 0.97 }, 
            { opacity: 1, y: 0, scale: 1, duration: 0.7, ease: 'power3.out' }
        );
    }

    if (registerCard) {
        gsap.fromTo(registerCard, 
            { opacity: 0, y: 30, scale: 0.97 }, 
            { opacity: 1, y: 0, scale: 1, duration: 0.7, ease: 'power3.out' }
        );
    }

    // ================= 7. HOVER MICRO-ANIMATION ON CARDS =================
    const interactiveCards = document.querySelectorAll('[data-category-section] article, [data-category-section] > div > div');
    interactiveCards.forEach(card => {
        card.addEventListener('mouseenter', () => {
            gsap.to(card, { y: -3, duration: 0.25, ease: 'power1.out' });
        });
        card.addEventListener('mouseleave', () => {
            gsap.to(card, { y: 0, duration: 0.25, ease: 'power1.out' });
        });
    });
});
