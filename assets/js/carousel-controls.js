// assets/js/carousel-controls.js
// Pause / play button for the home page slideshow, and no autoplay for people who
// have "reduce motion" turned on in their device settings.

document.addEventListener('DOMContentLoaded', function () {
    const el = document.getElementById('detCarousel');
    const btn = document.getElementById('carouselPause');
    if (!el || !btn || typeof bootstrap === 'undefined') return;

    const carousel = bootstrap.Carousel.getOrCreateInstance(el);
    let paused = false;

    function setPaused(value) {
        paused = value;
        if (paused) { carousel.pause(); } else { carousel.cycle(); }
        btn.textContent = paused ? 'Play' : 'Pause';
        btn.setAttribute('aria-label', paused ? 'Play slideshow' : 'Pause slideshow');
        btn.setAttribute('aria-pressed', paused ? 'true' : 'false');
    }

    btn.addEventListener('click', () => setPaused(!paused));

    const reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)');
    if (reduce && reduce.matches) setPaused(true);
});
