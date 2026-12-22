document.addEventListener("DOMContentLoaded", function () {

    const menuToggle = document.querySelector('.menu-toggle');
    const navLinks = document.querySelector('.nav-links');
    const dropdowns = document.querySelectorAll('.dropdown');

    // ===========================
    // MOBILE MENU TOGGLE
    // ===========================
    if (menuToggle && navLinks) {
        menuToggle.addEventListener('click', (e) => {
            e.stopPropagation();

            navLinks.classList.toggle('active');

            // Change icon
            menuToggle.textContent = navLinks.classList.contains('active') ? '✕' : '☰';

            // Close all dropdowns when menu closes
            if (!navLinks.classList.contains('active')) {
                dropdowns.forEach(d => d.classList.remove('active'));
            }
        });
    }

    // ===========================
    // MOBILE DROPDOWN FIX
    // ===========================
    dropdowns.forEach(dropdown => {

        const toggle = dropdown.querySelector('.dropdown-toggle');
        const submenu = dropdown.querySelector('.submenu');

        if (!toggle || !submenu) return;

        toggle.addEventListener('click', function (e) {

            const href = toggle.getAttribute('href');
            const isPureParent = !href || href === '#';   // MEDIA / QUICK LINKS / OTHER LINKS
            const isMobile = window.innerWidth <= 859;

            // On mobile, and for pure parent toggles, the click only opens/closes the
            // submenu — it must NOT navigate or jump to the top of the page.
            if (isMobile || isPureParent) {
                e.preventDefault();
                e.stopPropagation();
            }

            const isOpen = dropdown.classList.contains('active');

            // Close all dropdowns
            dropdowns.forEach(d => d.classList.remove('active'));

            // Open clicked one only (works on desktop AND mobile)
            if (!isOpen) {
                dropdown.classList.add('active');
            }
        });

        // Prevent submenu click from closing menu
        submenu.addEventListener('click', function (e) {
            e.stopPropagation();
        });
    });

    // ===========================
    // CLOSE MENU ON OUTSIDE CLICK
    // ===========================
    document.addEventListener('click', (e) => {
        // On desktop, close a click-opened dropdown when clicking outside the menu.
        if (!e.target.closest('.dropdown')) {
            dropdowns.forEach(d => d.classList.remove('active'));
        }

        if (window.innerWidth <= 859) {
            if (!e.target.closest('nav')) {
                navLinks.classList.remove('active');
                if (menuToggle) menuToggle.textContent = '☰';
                dropdowns.forEach(d => d.classList.remove('active'));
            }
        }
    });

    // ===========================
    // SMOOTH SCROLL
    // ===========================
    const headerEl = document.querySelector("header");
    // Header is two rows tall now; offset by its full height + breathing room
    const headerOffset = () => (headerEl ? headerEl.offsetHeight + 10 : 90);

    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {

            // Skip dropdown toggle click
            if (this.classList.contains('dropdown-toggle') && window.innerWidth <= 859) {
                return;
            }

            const href = this.getAttribute('href');
            const target = document.querySelector(href);

            if (target) {
                e.preventDefault();

                navLinks.classList.remove('active');
                if (menuToggle) menuToggle.textContent = '☰';

                window.scrollTo({
                    top: target.getBoundingClientRect().top + window.scrollY - headerOffset(),
                    behavior: "smooth"
                });
            }
        });
    });

    // ===========================
    // SCROLL ANIMATION
    // ===========================
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = 1;
                entry.target.style.transform = "translateY(0)";
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.card, .news-card, .about p').forEach(el => {
        el.style.opacity = 0;
        el.style.transform = "translateY(25px)";
        el.style.transition = "0.6s";
        observer.observe(el);
    });

    // ===========================
    // HEADER SHADOW ON SCROLL
    // ===========================
    const header = document.querySelector("header");

    window.addEventListener("scroll", () => {
        if (!header) return;

        if (window.scrollY > 50) {
            header.style.boxShadow = "0 4px 20px rgba(0,0,0,0.3)";
        } else {
            header.style.boxShadow = "0 4px 12px rgba(0,0,0,0.15)";
        }
    });

    // ===========================
    // RESET ON RESIZE
    // ===========================
    window.addEventListener("resize", () => {
        if (window.innerWidth > 859) {
            navLinks?.classList.remove("active");
            if (menuToggle) menuToggle.textContent = "☰";
            dropdowns.forEach(d => d.classList.remove("active"));
        }
    });

    // ===========================
    // ACTIVE LINK ON SCROLL
    // ===========================
    const sections = document.querySelectorAll("section[id]");

    window.addEventListener("scroll", () => {
        const scrollY = window.scrollY;

        sections.forEach(section => {
            const height = section.offsetHeight;
            const top = section.getBoundingClientRect().top + window.scrollY - headerOffset();
            const id = section.getAttribute("id");

            const link = document.querySelector(`.nav-links a[href="#${id}"]`);
            if (!link) return;

            if (scrollY > top && scrollY <= top + height) {
                document.querySelectorAll(".nav-links a").forEach(a => a.classList.remove("active"));
                link.classList.add("active");
            }
        });
    });

    // ===========================
    // ACCESSIBILITY (ENTER KEY)
    // ===========================
    document.querySelectorAll(".dropdown-toggle").forEach(link => {
        link.addEventListener("keydown", e => {
            if (e.key === "Enter" && window.innerWidth <= 859) {
                e.preventDefault();
                const dropdown = link.parentElement;
                dropdown.classList.toggle("active");
            }
        });
    });

    // ===========================
    // CONSOLE MESSAGE
    // ===========================
    console.log(
        "%c NLC India Limited - Corporate Communication Department ",
        "background:#1e3a8a;color:#fff;padding:10px;font-size:16px;font-weight:bold"
    );

});

const DOT_CLICK_PAUSE = 30000;

/* ===========================
   MAIN 16:9 SLIDER
=========================== */
let slideIndex = 0;
let mainSlideTimer = null;
const MAIN_SLIDE_DELAY = 12000;

const slides = document.querySelectorAll(".slide");
const dots = document.querySelectorAll(".dot");

function showSlide(index) {
    if (!slides.length) return;

    if (index >= slides.length) {
        slideIndex = 0;
    }

    if (index < 0) {
        slideIndex = slides.length - 1;
    }

    slides.forEach((slide, i) => {
        slide.classList.remove("active", "previous");

        if (i < slideIndex) {
            slide.classList.add("previous");
        }
    });

    dots.forEach(dot => {
        dot.classList.remove("active");
    });

    slides[slideIndex].classList.add("active");
    if (dots[slideIndex]) {
        dots[slideIndex].classList.add("active");
    }
}

function scheduleMainSlide(delay = MAIN_SLIDE_DELAY) {
    clearTimeout(mainSlideTimer);
    mainSlideTimer = setTimeout(() => {
        slideIndex++;
        showSlide(slideIndex);
        scheduleMainSlide(MAIN_SLIDE_DELAY);
    }, delay);
}

/* Next / Previous */
function changeSlide(direction) {
    slideIndex += direction;
    showSlide(slideIndex);
    scheduleMainSlide(MAIN_SLIDE_DELAY);
}

/* Specific slide (dot click: wait 30s, then resume normal cycle) */
function currentSlide(index) {
    slideIndex = index;
    showSlide(slideIndex);
    scheduleMainSlide(DOT_CLICK_PAUSE);
}

/* Initial */
showSlide(slideIndex);
scheduleMainSlide(MAIN_SLIDE_DELAY);


/* ===========================
   PORTRAIT SLIDER (LEFT)
=========================== */
let portraitIndex = 0;
let portraitTimer = null;
const PORTRAIT_DELAY = 7000;

const pSlides = document.querySelectorAll(".p-slide");
const pDots = document.querySelectorAll(".p-dot");

function showPortrait(index) {
    if (!pSlides.length) return;

    if (index >= pSlides.length) {
        portraitIndex = 0;
    }

    if (index < 0) {
        portraitIndex = pSlides.length - 1;
    }

    pSlides.forEach((slide, i) => {
        slide.classList.remove("active", "previous");

        if (i < portraitIndex) {
            slide.classList.add("previous");
        }
    });

    pDots.forEach(dot => {
        dot.classList.remove("active");
    });

    pSlides[portraitIndex].classList.add("active");
    if (pDots[portraitIndex]) {
        pDots[portraitIndex].classList.add("active");
    }
}

function schedulePortraitSlide(delay = PORTRAIT_DELAY) {
    clearTimeout(portraitTimer);
    portraitTimer = setTimeout(() => {
        portraitIndex++;
        showPortrait(portraitIndex);
        schedulePortraitSlide(PORTRAIT_DELAY);
    }, delay);
}

/* Next / Previous portrait */
function changePortrait(direction) {
    portraitIndex += direction;
    showPortrait(portraitIndex);
    schedulePortraitSlide(PORTRAIT_DELAY);
}

/* Specific portrait (dot click: wait 30s, then resume normal cycle) */
function currentPortrait(index) {
    portraitIndex = index;
    showPortrait(portraitIndex);
    schedulePortraitSlide(DOT_CLICK_PAUSE);
}

/* Initial */
showPortrait(portraitIndex);
schedulePortraitSlide(PORTRAIT_DELAY);


/* ===========================
   CARD CAROUSEL ENGINE
=========================== */
document.addEventListener('DOMContentLoaded', () => {
    const cards = Array.from(document.querySelectorAll('.card'));
    const indicatorsContainer = document.getElementById('indicators');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const engine = document.getElementById('carouselEngine');

    if (!cards.length || !indicatorsContainer || !engine) return;

    let currentIndex = 0;
    const total = cards.length;
    const autoPlayInterval = 5000;
    let autoPlayTimer = null;

    // Build Pagination Dots
    cards.forEach((_, idx) => {
        const dot = document.createElement('div');
        dot.classList.add('dot-pill');
        if (idx === 0) dot.classList.add('active');
        dot.addEventListener('click', () => goTo(idx, DOT_CLICK_PAUSE));
        indicatorsContainer.appendChild(dot);
    });

    const dots = Array.from(indicatorsContainer.children);

    function updateCarousel() {
        cards.forEach((card, index) => {
            card.classList.remove('active', 'prev-card', 'next-card', 'hidden');

            if (index === currentIndex) {
                card.classList.add('active');
            } else if (index === (currentIndex - 1 + total) % total) {
                card.classList.add('prev-card');
            } else if (index === (currentIndex + 1) % total) {
                card.classList.add('next-card');
            } else {
                card.classList.add('hidden');
            }
        });

        dots.forEach((dot, index) => {
            dot.classList.toggle('active', index === currentIndex);
        });
    }

    function scheduleNextAutoplay(delay = autoPlayInterval) {
        clearTimeout(autoPlayTimer);
        autoPlayTimer = setTimeout(() => {
            next();
            scheduleNextAutoplay(autoPlayInterval);
        }, delay);
    }

    function goTo(index, delay = autoPlayInterval) {
        currentIndex = index;
        updateCarousel();
        scheduleNextAutoplay(delay);
    }

    function next() {
        currentIndex = (currentIndex + 1) % total;
        updateCarousel();
    }

    function prev() {
        currentIndex = (currentIndex - 1 + total) % total;
        updateCarousel();
    }

    function startAutoplay() {
        scheduleNextAutoplay(autoPlayInterval);
    }

    function resetAutoplay() {
        scheduleNextAutoplay(autoPlayInterval);
    }

    // Touch & Swipe Support
    let startX = 0;
    engine.addEventListener('touchstart', e => { startX = e.touches[0].clientX; }, { passive: true });
    engine.addEventListener('touchend', e => {
        const diffX = startX - e.changedTouches[0].clientX;
        if (Math.abs(diffX) > 40) {
            if (diffX > 0) { next(); } else { prev(); }
            resetAutoplay();
        }
    }, { passive: true });

    // Navigation Click Handlers
    nextBtn?.addEventListener('click', () => { next(); resetAutoplay(); });
    prevBtn?.addEventListener('click', () => { prev(); resetAutoplay(); });

    // Hover Pause Behavior
    engine.addEventListener('mouseenter', () => clearTimeout(autoPlayTimer));
    engine.addEventListener('mouseleave', startAutoplay);

    // Initialize
    updateCarousel();
    startAutoplay();
});
