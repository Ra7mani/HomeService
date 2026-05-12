/* ============================================================
   ANIMATIONS.JS — IntersectionObserver for scroll reveal
   ============================================================ */

document.addEventListener('DOMContentLoaded', function () {

    /* Observe all .animate, .animate-left, .animate-right, .animate-scale elements */
    var animatedSelectors = ['.animate', '.animate-left', '.animate-right', '.animate-scale'];
    var elements = document.querySelectorAll(animatedSelectors.join(', '));

    if (!elements.length) return;

    var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                /* Stop observing once visible to save resources */
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.15,
        rootMargin: '0px 0px -40px 0px'
    });

    elements.forEach(function (el) {
        observer.observe(el);
    });

});
