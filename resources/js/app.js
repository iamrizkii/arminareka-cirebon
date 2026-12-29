document.addEventListener('DOMContentLoaded', () => {
    // Mobile navigation drawer
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
        mobileMenu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => mobileMenu.classList.add('hidden'));
        });
    }

    // Hero Typewriter Slogan Effect
    const typingEl = document.getElementById('heroTypingText');
    if (typingEl) {
        let phrases = [];
        try {
            phrases = JSON.parse(typingEl.getAttribute('data-phrases') || '[]');
        } catch {
            phrases = [];
        }
        if (phrases.length === 0) {
            phrases = [typingEl.textContent?.trim() || 'Baitullah'];
        }

        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (reducedMotion || phrases.length === 1) {
            typingEl.textContent = phrases[0];
        } else {
            let phraseIndex = 0;
            let charIndex = phrases[0].length;
            let isDeleting = false;

            const tick = () => {
                const current = phrases[phraseIndex];

                if (!isDeleting) {
                    charIndex++;
                    typingEl.textContent = current.slice(0, charIndex);

                    if (charIndex >= current.length) {
                        isDeleting = true;
                        setTimeout(tick, 2200);
                        return;
                    }
                    setTimeout(tick, 75);
                } else {
                    charIndex--;
                    typingEl.textContent = current.slice(0, Math.max(0, charIndex));

                    if (charIndex <= 0) {
                        isDeleting = false;
                        phraseIndex = (phraseIndex + 1) % phrases.length;
                        setTimeout(tick, 320);
                        return;
                    }
                    setTimeout(tick, 40);
                }
            };

            setTimeout(() => {
                isDeleting = true;
                tick();
            }, 1800);
        }
    }

    // Hero Background Slideshow (Mixed Photo & Video)
    const slides = Array.from(document.querySelectorAll('[data-hero-slide]'));
    const dots = Array.from(document.querySelectorAll('[data-hero-dot]'));
    const prevSlideBtn = document.getElementById('heroSlidePrev');
    const nextSlideBtn = document.getElementById('heroSlideNext');

    if (slides.length > 1) {
        let activeSlide = 0;
        let slideTimer = null;

        const clearSlideTimer = () => {
            if (slideTimer) {
                clearTimeout(slideTimer);
                slideTimer = null;
            }
        };

        const goToSlide = (nextIdx) => {
            clearSlideTimer();
            const normalized = (nextIdx + slides.length) % slides.length;

            slides.forEach((slide, idx) => {
                const isTarget = idx === normalized;
                slide.classList.toggle('opacity-100', isTarget);
                slide.classList.toggle('opacity-0', !isTarget);
                slide.classList.toggle('z-10', isTarget);
                slide.classList.toggle('z-0', !isTarget);

                const img = slide.querySelector('img');
                if (img) {
                    img.classList.remove('hero-slide-active-img');
                    if (isTarget) {
                        void img.offsetWidth;
                        img.classList.add('hero-slide-active-img');
                    }
                }

                const vid = slide.querySelector('video');
                if (vid) {
                    if (isTarget) {
                        vid.currentTime = 0;
                        vid.play().catch(() => {});
                    } else {
                        vid.pause();
                    }
                }
            });

            dots.forEach((dot, idx) => {
                const isTarget = idx === normalized;
                dot.classList.toggle('bg-gold-400', isTarget);
                dot.classList.toggle('w-7', isTarget);
                dot.classList.toggle('bg-white/40', !isTarget);
                dot.classList.toggle('w-2.5', !isTarget);
            });

            activeSlide = normalized;
            const currentEl = slides[activeSlide];
            const isVideo = currentEl.getAttribute('data-slide-type') === 'video';
            const delay = isVideo ? 14000 : 5500;
            slideTimer = setTimeout(() => goToSlide(activeSlide + 1), delay);
        };

        slides.forEach((slide, idx) => {
            const vid = slide.querySelector('video');
            if (vid) {
                vid.addEventListener('ended', () => {
                    if (idx === activeSlide) {
                        goToSlide(activeSlide + 1);
                    }
                });
            }
        });

        dots.forEach((dot, idx) => {
            dot.addEventListener('click', () => goToSlide(idx));
        });

        prevSlideBtn?.addEventListener('click', () => goToSlide(activeSlide - 1));
        nextSlideBtn?.addEventListener('click', () => goToSlide(activeSlide + 1));

        goToSlide(0);
    } else if (slides.length === 1) {
        const vid = slides[0].querySelector('video');
        vid?.play().catch(() => {});
    }

    // Package category filter
    const filterButtons = document.querySelectorAll('[data-package-filter]');
    const packageCards = document.querySelectorAll('[data-package-card]');
    const emptyState = document.getElementById('packagesEmptyState');

    if (filterButtons.length > 0) {
        filterButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const selected = btn.getAttribute('data-package-filter');
                filterButtons.forEach((b) => {
                    b.classList.remove('bg-navy-800', 'text-white', 'shadow-md');
                    b.classList.add('bg-white', 'text-slate-700', 'border', 'border-slate-200');
                });
                btn.classList.remove('bg-white', 'text-slate-700', 'border', 'border-slate-200');
                btn.classList.add('bg-navy-800', 'text-white', 'shadow-md');

                let visibleCount = 0;
                packageCards.forEach((card) => {
                    const cat = card.getAttribute('data-category');
                    const show = selected === 'all' || cat === selected;
                    card.classList.toggle('hidden', !show);
                    if (show) visibleCount++;
                });

                if (emptyState) {
                    emptyState.classList.toggle('hidden', visibleCount > 0);
                }
            });
        });
    }

    // Education category filter
    const eduFilterButtons = document.querySelectorAll('[data-education-filter]');
    const eduCards = document.querySelectorAll('[data-education-card]');

    if (eduFilterButtons.length > 0) {
        eduFilterButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const selected = btn.getAttribute('data-education-filter');
                eduFilterButtons.forEach((b) => {
                    b.classList.remove('bg-navy-800', 'text-white', 'shadow-md');
                    b.classList.add('bg-white', 'text-slate-700', 'border', 'border-slate-200');
                });
                btn.classList.remove('bg-white', 'text-slate-700', 'border', 'border-slate-200');
                btn.classList.add('bg-navy-800', 'text-white', 'shadow-md');

                eduCards.forEach((card) => {
                    const cat = card.getAttribute('data-category');
                    const show = selected === 'all' || cat === selected;
                    card.classList.toggle('hidden', !show);
                });
            });
        });
    }

    // Floating scroll navigation active highlight
    const sections = document.querySelectorAll('section[id], footer[id]');
    const navLinks = document.querySelectorAll('[data-scroll-link]');

    if (sections.length > 0 && navLinks.length > 0 && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    const id = entry.target.getAttribute('id');
                    navLinks.forEach((link) => {
                        const target = link.getAttribute('href')?.replace('#', '');
                        const isActive = target === id;
                        if (link.hasAttribute('data-float-pill')) {
                            link.classList.toggle('bg-navy-800', isActive);
                            link.classList.toggle('text-white', isActive);
                            link.classList.toggle('text-slate-600', !isActive);
                            link.classList.toggle('hover:text-navy-800', !isActive);
                        } else {
                            link.classList.toggle('text-gold-600', isActive);
                            link.classList.toggle('font-semibold', isActive);
                        }
                    });
                });
            },
            { rootMargin: '-35% 0px -55% 0px' }
        );

        sections.forEach((sec) => observer.observe(sec));
    }

    // Lightbox modal for Package Posters and Gallery Photos
    const lightboxModal = document.getElementById('lightboxModal');
    const lightboxImg = document.getElementById('lightboxImg');
    const lightboxTitle = document.getElementById('lightboxTitle');
    const lightboxCaption = document.getElementById('lightboxCaption');
    const lightboxClose = document.getElementById('lightboxClose');
    const lightboxPrev = document.getElementById('lightboxPrev');
    const lightboxNext = document.getElementById('lightboxNext');

    let currentGroupItems = [];
    let currentIndex = 0;

    const renderLightbox = () => {
        const item = currentGroupItems[currentIndex];
        if (!item || !lightboxImg) return;
        lightboxImg.src = item.src;
        lightboxImg.alt = item.title || '';
        if (lightboxTitle) lightboxTitle.textContent = item.title || '';
        if (lightboxCaption) lightboxCaption.textContent = item.caption || '';
        const hasMultiple = currentGroupItems.length > 1;
        if (lightboxPrev) lightboxPrev.classList.toggle('hidden', !hasMultiple);
        if (lightboxNext) lightboxNext.classList.toggle('hidden', !hasMultiple);
    };

    const openLightbox = (group, index) => {
        const triggers = Array.from(document.querySelectorAll(`[data-lightbox-group="${group}"]`));
        currentGroupItems = triggers.map((el) => ({
            src: el.getAttribute('data-src'),
            title: el.getAttribute('data-title') || '',
            caption: el.getAttribute('data-caption') || '',
        }));
        currentIndex = index;
        renderLightbox();
        lightboxModal?.classList.remove('hidden');
        lightboxModal?.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    };

    const closeLightbox = () => {
        lightboxModal?.classList.add('hidden');
        lightboxModal?.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    };

    document.querySelectorAll('[data-lightbox-group]').forEach((trigger) => {
        trigger.addEventListener('click', (e) => {
            e.preventDefault();
            const group = trigger.getAttribute('data-lightbox-group');
            const groupTriggers = Array.from(document.querySelectorAll(`[data-lightbox-group="${group}"]`));
            const idx = groupTriggers.indexOf(trigger);
            openLightbox(group, Math.max(0, idx));
        });
    });

    lightboxClose?.addEventListener('click', closeLightbox);
    lightboxPrev?.addEventListener('click', () => {
        if (currentGroupItems.length === 0) return;
        currentIndex = (currentIndex - 1 + currentGroupItems.length) % currentGroupItems.length;
        renderLightbox();
    });
    lightboxNext?.addEventListener('click', () => {
        if (currentGroupItems.length === 0) return;
        currentIndex = (currentIndex + 1) % currentGroupItems.length;
        renderLightbox();
    });
    lightboxModal?.addEventListener('click', (e) => {
        if (e.target === lightboxModal) closeLightbox();
    });

    // Video modal player
    const videoModal = document.getElementById('videoModal');
    const videoPlayer = document.getElementById('videoPlayer');
    const videoModalTitle = document.getElementById('videoModalTitle');
    const videoModalCaption = document.getElementById('videoModalCaption');
    const videoModalClose = document.getElementById('videoModalClose');

    const closeVideoModal = () => {
        if (videoPlayer) {
            videoPlayer.pause();
            videoPlayer.removeAttribute('src');
            videoPlayer.load();
        }
        videoModal?.classList.add('hidden');
        videoModal?.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    };

    document.querySelectorAll('[data-video-trigger]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const src = trigger.getAttribute('data-video-src');
            const title = trigger.getAttribute('data-video-title') || '';
            const caption = trigger.getAttribute('data-video-caption') || '';
            if (!videoPlayer || !src) return;

            videoPlayer.src = src;
            if (videoModalTitle) videoModalTitle.textContent = title;
            if (videoModalCaption) videoModalCaption.textContent = caption;

            videoModal?.classList.remove('hidden');
            videoModal?.classList.add('flex');
            document.body.classList.add('overflow-hidden');
            videoPlayer.play().catch(() => {});
        });
    });

    videoModalClose?.addEventListener('click', closeVideoModal);
    videoModal?.addEventListener('click', (e) => {
        if (e.target === videoModal) closeVideoModal();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeLightbox();
            closeVideoModal();
        } else if (e.key === 'ArrowLeft' && lightboxModal && !lightboxModal.classList.contains('hidden')) {
            lightboxPrev?.click();
        } else if (e.key === 'ArrowRight' && lightboxModal && !lightboxModal.classList.contains('hidden')) {
            lightboxNext?.click();
        }
    });
});
