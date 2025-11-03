/**
 * Animation on Scroll functionality
 * Adds 'animated' class to elements with 'anim' class when they come into view
 */

(function() {
    'use strict';

    // Animation on scroll functionality
    function initAnimationOnScroll() {
        const animatedElements = document.querySelectorAll('.anim');

        if (animatedElements.length === 0) return;
        if (window.innerWidth < 1200) return;

        // Create Intersection Observer for better performance
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animated');
                    // Unobserve after animation is triggered (optional)
                    // observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1, // Trigger when 10% of element is visible
            rootMargin: '0px 0px -50px 0px' // Trigger slightly before element is fully in view
        });

        // Observe all elements with .anim class
        animatedElements.forEach(element => {
            observer.observe(element);
        });
    }

    // Fallback for older browsers (optional)
    function initAnimationOnScrollFallback() {
        const animatedElements = document.querySelectorAll('.anim');

        if (animatedElements.length === 0) return;

        function checkScroll() {
            animatedElements.forEach(element => {
                if (element.classList.contains('animated')) return;

                const elementTop = element.getBoundingClientRect().top;
                const elementBottom = element.getBoundingClientRect().bottom;
                const windowHeight = window.innerHeight;

                // Check if element is in viewport
                if (elementTop < windowHeight && elementBottom > 0) {
                    element.classList.add('animated');
                }
            });
        }

        // Check on scroll and on load
        window.addEventListener('scroll', checkScroll);
        window.addEventListener('resize', checkScroll);
        checkScroll(); // Initial check
    }

    function initContactPopup() {
        var popup = document.getElementById('contact-popup');
        if (!popup) return;
        var overlay = popup.querySelector('.contact-popup__overlay');
        var closeBtn = popup.querySelector('.contact-popup__close');

        function open() {
            popup.setAttribute('aria-hidden', 'false');
        }
        function close() {
            popup.setAttribute('aria-hidden', 'true');
        }

        document.addEventListener('click', function (e) {
            var trigger = e.target.closest('.show-contact-information');
            if (trigger) {
                e.preventDefault();
                open();
            }
        });

        if (overlay) overlay.addEventListener('click', close);
        if (closeBtn) closeBtn.addEventListener('click', close);
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') close();
        });
    }

    function initAll() {
        if ('IntersectionObserver' in window) {
            initAnimationOnScroll();
        } else {
            initAnimationOnScrollFallback();
        }
        initContactPopup();
    }

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAll);
    } else {
        initAll();
    }

    // Export for potential external use
    window.PichinaAnimation = {
        initAnimationOnScroll: initAnimationOnScroll,
        initAnimationOnScrollFallback: initAnimationOnScrollFallback
    };

})();

// Services List interactions: REST preview + modal
(function(){
    function qs(sel, ctx){ return (ctx||document).querySelector(sel); }
    function qsa(sel, ctx){ return Array.prototype.slice.call((ctx||document).querySelectorAll(sel)); }
    var list = qs('[data-services-list]');
    if (!list) return;

    var modal = document.getElementById('services-modal');
    var modalContent = qs('[data-services-modal-content]', modal || document);
    function openModal() {
        if (modal) modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('is-loading');
    }
    function closeModal() {
        if (modal) modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('is-loading');
    }
    document.addEventListener('click', function(e){
        if (e.target.closest('.services-modal__overlay') || e.target.closest('.services-modal__close')) closeModal();
    });

    document.addEventListener('keydown', function(e){
        if (e.key === 'Escape' && modal && modal.getAttribute('aria-hidden') === 'false') {
            closeModal();
        }
    });

    function restGetService(id){
        var url = '/wp-json/wp/v2/services/' + id + '?_embed';
        return fetch(url).then(function(r){ return r.json(); });
    }

    qsa('.services-list__item', list).forEach(function(item){
        var id = item.getAttribute('data-service-id');
        var hover = qs('.services-list__hover', item);
        var btn = qs('.services-list__button', item);

        item.addEventListener('mouseenter', function(){
            if (!hover) return;
            hover.innerHTML = '';
            restGetService(id).then(function(data){
                var media = (data && data._embedded && data._embedded['wp:featuredmedia'] && data._embedded['wp:featuredmedia'][0]);
                var src = media && media.source_url ? media.source_url : '';
                if (src) {
                    hover.innerHTML = '<img src="'+src+'" alt="" style="width:100%;height:100%;object-fit:cover;">';
                }
            }).catch(function(){});
        });

        if (btn) btn.addEventListener('click', function(){
            if (!modal || !modalContent) {
                return;
            }

            btn.disabled = true;
            btn.classList.add('is-loading');

            // Add preloader to modal content (do not remove existing content)
            var preloader = document.createElement('div');
            preloader.className = 'services-modal__preloader';
            preloader.innerHTML = '<span class="loader"></span>';
            btn.appendChild(preloader);

            restGetService(id).then(function(data){
                // Remove preloader from modal content
                if (preloader && preloader.parentNode) {
                    btn.removeChild(preloader);
                }
                btn.disabled = false;
                btn.classList.remove('is-loading');
                var content = data && data.content && data.content.rendered ? data.content.rendered : '';
                modalContent.innerHTML = content;
                openModal(); // Open modal only after content is loaded
            }).catch(function(error){
                if (preloader && preloader.parentNode) {
                    btn.removeChild(preloader);
                }
                btn.disabled = false;
                btn.classList.remove('is-loading');
                modalContent.innerHTML = '<p>Error loading service content.</p>';
                openModal(); // Still open modal to show error
            });
        });
    });
})();
