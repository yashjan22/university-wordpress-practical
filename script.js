/**
 * University of Aberdeen Mumbai
 * Main JavaScript File
 */

document.addEventListener('DOMContentLoaded', function() {
  // Initialize slider
  initHeroSlider();

  // Initialize mobile navigation
  initMobileNav();
});

/**
 * Hero Slider Functionality
 */
function initHeroSlider() {
  const slides = document.querySelectorAll('.hero-slide');
  const dots = document.querySelectorAll('.dot');
  const prev = document.querySelector('.hero-arrow.prev');
  const next = document.querySelector('.hero-arrow.next');

  if (!slides.length || !dots.length) return;

  let current = 0;
  let autoPlay;

  /**
   * Show specific slide
   * @param {number} index - Slide index to show
   */
  function showSlide(index) {
    current = (index + slides.length) % slides.length;

    // Update slides
    slides.forEach(function(slide, i) {
      slide.classList.toggle('active', i === current);
    });

    // Update dots
    dots.forEach(function(dot, i) {
      dot.classList.toggle('active', i === current);
      dot.setAttribute('aria-current', i === current ? 'true' : 'false');
    });
  }

  /**
   * Start auto-play
   */
  function startAutoPlay() {
    stopAutoPlay();
    autoPlay = setInterval(function() {
      showSlide(current + 1);
    }, 6000);
  }

  /**
   * Stop auto-play
   */
  function stopAutoPlay() {
    if (autoPlay) {
      clearInterval(autoPlay);
    }
  }

  /**
   * Restart auto-play (on user interaction)
   */
  function restartAutoPlay() {
    stopAutoPlay();
    startAutoPlay();
  }

  // Previous button click
  if (prev) {
    prev.addEventListener('click', function() {
      showSlide(current - 1);
      restartAutoPlay();
    });
  }

  // Next button click
  if (next) {
    next.addEventListener('click', function() {
      showSlide(current + 1);
      restartAutoPlay();
    });
  }

  // Dot indicators click
  dots.forEach(function(dot, i) {
    dot.addEventListener('click', function() {
      showSlide(i);
      restartAutoPlay();
    });
  });

  // Start auto-play on load
  startAutoPlay();
}

/**
 * Mobile Navigation Toggle
 */
function initMobileNav() {
  const menuToggle = document.querySelector('.menu-toggle');
  const nav = document.querySelector('.main-nav');

  if (!menuToggle || !nav) return;

  menuToggle.addEventListener('click', function() {
    const isOpen = nav.classList.toggle('open');
    menuToggle.setAttribute('aria-expanded', String(isOpen));
  });

  // Close menu when clicking nav links
  nav.querySelectorAll('a').forEach(function(link) {
    link.addEventListener('click', function() {
      nav.classList.remove('open');
      menuToggle.setAttribute('aria-expanded', 'false');
    });
  });

  // Close menu on escape key
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && nav.classList.contains('open')) {
      nav.classList.remove('open');
      menuToggle.setAttribute('aria-expanded', 'false');
    }
  });

  // Close menu on resize to desktop
  window.addEventListener('resize', function() {
    if (window.innerWidth > 620 && nav.classList.contains('open')) {
      nav.classList.remove('open');
      menuToggle.setAttribute('aria-expanded', 'false');
    }
  });
}