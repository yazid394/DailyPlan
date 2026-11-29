document.addEventListener('DOMContentLoaded', function () {
    const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const easeOutCubic = function (value) {
        return 1 - Math.pow(1 - value, 3);
    };

    // Navbar melayang: kompak saat scroll, pill geser, scrollspy, dan menu seluler.
    const navbar = document.getElementById('floating-navbar');
    const navbarWrapper = document.getElementById('floating-navbar-wrapper');
    const navMenu = navbar ? navbar.querySelector('.dp-nav-menu') : null;
    const navIndicator = document.getElementById('nav-pill-indicator');
    const menuToggle = document.getElementById('nav-menu-toggle');
    const mobilePanel = document.getElementById('mobile-nav-panel');
    const desktopLinks = Array.from(document.querySelectorAll('.dp-nav-link'));
    const mobileLinks = Array.from(document.querySelectorAll('.dp-mobile-nav-link'));
    const linkSections = desktopLinks
        .map(function (link) {
            return { link: link, section: document.querySelector(link.getAttribute('href')) };
        })
        .filter(function (pair) {
            return pair.section !== null;
        });

    let activeLink = desktopLinks[0] || null;
    let hoveredLink = null;
    let scrollFrame = null;

    const moveIndicator = function (link) {
        if (!navIndicator || !navMenu || !link || window.innerWidth <= 768) {
            return;
        }

        navIndicator.style.width = link.offsetWidth + 'px';
        navIndicator.style.transform = 'translateX(' + link.offsetLeft + 'px)';
        navIndicator.classList.add('is-ready');
    };

    const syncActiveState = function (link) {
        if (!link) {
            return;
        }

        activeLink = link;
        const href = link.getAttribute('href');

        desktopLinks.forEach(function (item) {
            const isActive = item === link;
            item.classList.toggle('is-active', isActive);

            if (isActive) {
                item.setAttribute('aria-current', 'true');
            } else {
                item.removeAttribute('aria-current');
            }
        });

        mobileLinks.forEach(function (item) {
            item.classList.toggle('is-active', item.getAttribute('href') === href);
        });

        moveIndicator(link);
    };

    const setMobileMenu = function (open) {
        if (!mobilePanel || !menuToggle) {
            return;
        }

        mobilePanel.classList.toggle('is-open', open);
        menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        menuToggle.setAttribute('aria-label', open ? 'Tutup menu navigasi' : 'Buka menu navigasi');
    };

    const syncNavbarOnScroll = function () {
        const scrollY = window.scrollY || window.pageYOffset;
        const compact = scrollY > 30;

        if (navbar) {
            navbar.classList.toggle('is-scrolled', compact);
        }
        if (navbarWrapper) {
            navbarWrapper.classList.toggle('is-scrolled', compact);
        }

        let currentLink = desktopLinks[0] || null;
        linkSections.forEach(function (pair) {
            const sectionTop = pair.section.getBoundingClientRect().top + scrollY;

            if (sectionTop <= scrollY + 150) {
                currentLink = pair.link;
            }
        });

        if (currentLink && currentLink !== activeLink && !hoveredLink) {
            syncActiveState(currentLink);
        }
    };

    desktopLinks.forEach(function (link) {
        link.addEventListener('mouseenter', function () {
            hoveredLink = link;
            moveIndicator(link);
        });

        link.addEventListener('focus', function () {
            hoveredLink = link;
            moveIndicator(link);
        });

        link.addEventListener('click', function () {
            syncActiveState(link);
            setMobileMenu(false);
        });
    });

    mobileLinks.forEach(function (link) {
        link.addEventListener('click', function () {
            const target = desktopLinks.find(function (item) {
                return item.getAttribute('href') === link.getAttribute('href');
            });

            if (target) {
                syncActiveState(target);
            }
            setMobileMenu(false);
        });
    });

    if (navMenu) {
        navMenu.addEventListener('mouseleave', function () {
            hoveredLink = null;
            moveIndicator(activeLink);
        });

        navMenu.addEventListener('focusout', function (event) {
            if (!navMenu.contains(event.relatedTarget)) {
                hoveredLink = null;
                moveIndicator(activeLink);
            }
        });
    }

    if (menuToggle && mobilePanel) {
        menuToggle.addEventListener('click', function (event) {
            event.stopPropagation();
            setMobileMenu(!mobilePanel.classList.contains('is-open'));
        });
    }

    if (navbarWrapper) {
        document.addEventListener('click', function (event) {
            if (!navbarWrapper.contains(event.target)) {
                setMobileMenu(false);
            }
        });
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            setMobileMenu(false);
        }
    });

    window.addEventListener('scroll', function () {
        if (scrollFrame !== null) {
            return;
        }

        scrollFrame = requestAnimationFrame(function () {
            syncNavbarOnScroll();
            scrollFrame = null;
        });
    }, { passive: true });

    window.addEventListener('resize', function () {
        if (window.innerWidth > 768) {
            setMobileMenu(false);
        }
        moveIndicator(hoveredLink || activeLink);
    }, { passive: true });

    syncNavbarOnScroll();
    requestAnimationFrame(function () {
        moveIndicator(activeLink);
    });

    if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(function () {
            moveIndicator(hoveredLink || activeLink);
        });
    }

    // Mini-task: hitung progres fokus dan animasikan angkanya.
    const checks = Array.from(document.querySelectorAll('.dp-mini-check'));
    const focusNumber = document.querySelector('[data-focus-number]');
    const focusFill = document.querySelector('[data-focus-fill]');

    if (checks.length > 0 && focusNumber && focusFill) {
        let displayedFocus = parseInt(focusNumber.textContent, 10) || 0;
        let focusFrame = null;

        const renderFocus = function (value) {
            focusNumber.textContent = value + '%';
        };

        const animateFocus = function (target) {
            if (focusFrame !== null) {
                cancelAnimationFrame(focusFrame);
            }

            if (prefersReducedMotion) {
                displayedFocus = target;
                renderFocus(target);
                return;
            }

            const start = displayedFocus;
            const startedAt = performance.now();
            const duration = 420;

            const tick = function (now) {
                const progress = Math.min((now - startedAt) / duration, 1);
                displayedFocus = Math.round(start + (target - start) * easeOutCubic(progress));
                renderFocus(displayedFocus);

                if (progress < 1) {
                    focusFrame = requestAnimationFrame(tick);
                } else {
                    focusFrame = null;
                }
            };

            focusFrame = requestAnimationFrame(tick);
        };

        const syncFocus = function () {
            const completed = checks.filter(function (check) {
                return check.checked;
            }).length;
            const target = Math.round((completed / checks.length) * 100);

            focusFill.style.width = target + '%';
            animateFocus(target);
        };

        checks.forEach(function (check) {
            check.addEventListener('change', syncFocus);
        });

        syncFocus();
    }

    // Reveal bertahap dan count-up statistik saat masuk viewport.
    const reveals = Array.from(document.querySelectorAll('.dp-reveal'));
    if (reveals.length > 0) {
        if (prefersReducedMotion || !('IntersectionObserver' in window)) {
            reveals.forEach(function (element) {
                element.classList.add('is-visible');
            });
        } else {
            const revealObserver = new IntersectionObserver(function (entries, observer) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) {
                        return;
                    }

                    const index = reveals.indexOf(entry.target);
                    window.setTimeout(function () {
                        entry.target.classList.add('is-visible');
                    }, (index % 3) * 90);

                    observer.unobserve(entry.target);
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

            reveals.forEach(function (element) {
                revealObserver.observe(element);
            });
        }
    }

    const stat = document.querySelector('[data-stat-target]');
    if (stat) {
        const target = parseInt(stat.dataset.statTarget, 10) || 0;
        const format = function (value) {
            return value.toLocaleString('id-ID');
        };

        if (prefersReducedMotion || !('IntersectionObserver' in window)) {
            stat.textContent = format(target);
        } else {
            stat.textContent = format(0);

            const statObserver = new IntersectionObserver(function (entries, observer) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) {
                        return;
                    }

                    observer.unobserve(entry.target);
                    const startedAt = performance.now();
                    const duration = 1400;

                    const tick = function (now) {
                        const progress = Math.min((now - startedAt) / duration, 1);
                        stat.textContent = format(Math.round(target * easeOutCubic(progress)));

                        if (progress < 1) {
                            requestAnimationFrame(tick);
                        }
                    };

                    requestAnimationFrame(tick);
                });
            }, { threshold: 0.4 });

            statObserver.observe(stat);
        }
    }

    // Paralaks kursor halus pada maskot dan kartu mengambang.
    const hero = document.querySelector('.dp-hero');
    const finePointer = window.matchMedia && window.matchMedia('(pointer: fine)').matches;

    if (hero && finePointer && !prefersReducedMotion) {
        const layers = Array.from(hero.querySelectorAll('.dp-parallax'));
        let targetX = 0;
        let targetY = 0;
        let currentX = 0;
        let currentY = 0;
        let parallaxFrame = null;

        const tick = function () {
            currentX += (targetX - currentX) * 0.12;
            currentY += (targetY - currentY) * 0.12;

            layers.forEach(function (layer) {
                const depth = parseFloat(layer.dataset.depth || '0');
                layer.style.setProperty('--px', (currentX * depth).toFixed(2) + 'px');
                layer.style.setProperty('--py', (currentY * depth).toFixed(2) + 'px');
            });

            if (Math.abs(targetX - currentX) > 0.001 || Math.abs(targetY - currentY) > 0.001) {
                parallaxFrame = requestAnimationFrame(tick);
            } else {
                parallaxFrame = null;
            }
        };

        const schedule = function () {
            if (parallaxFrame === null) {
                parallaxFrame = requestAnimationFrame(tick);
            }
        };

        hero.addEventListener('mousemove', function (event) {
            const rect = hero.getBoundingClientRect();
            if (!rect.width || !rect.height) {
                return;
            }

            targetX = ((event.clientX - rect.left) / rect.width - 0.5) * 2;
            targetY = ((event.clientY - rect.top) / rect.height - 0.5) * 2;
            schedule();
        }, { passive: true });

        hero.addEventListener('mouseleave', function () {
            targetX = 0;
            targetY = 0;
            schedule();
        });
    }
});
