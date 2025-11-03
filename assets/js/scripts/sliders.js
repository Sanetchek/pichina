document.addEventListener('DOMContentLoaded', function () {
    // Initialize Slick Slider for services
    if (typeof jQuery !== 'undefined' && jQuery.fn.slick) {
        // Custom SVGs for next/prev arrows
        const isRtl = document.documentElement.dir === 'rtl';
        const nextArrowSvg = '<svg width="26" height="14" viewBox="0 0 26 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.272078 6.99998H25.7279M0.272078 6.99998C1.22809 6.99998 2.41673 7.57486 3.39608 8.17378C4.70352 8.97352 5.84267 10.0207 6.79797 11.2193C7.53901 12.1498 8.27158 13.2586 8.27228 14.0003M0.272078 6.99998C1.22809 6.99998 2.41673 6.42511 3.39608 5.82619C4.70352 5.02645 5.84267 3.97922 6.79797 2.78068C7.53901 1.85013 8.27158 0.741382 8.27228 -0.000373314" stroke="currentColor" stroke-width="2" /></svg>';
        const prevArrowSvg = '<svg width="26" height="14" viewBox="0 0 26 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M16 0C16 0.742 16.733 1.85 17.475 2.78C18.429 3.98 19.569 5.027 20.876 5.826C21.856 6.425 23.044 7 24 7M24 7C23.044 7 21.855 7.575 20.876 8.174C19.569 8.974 18.429 10.021 17.475 11.219C16.733 12.15 16 13.26 16 14M24 7H0" stroke="currentColor" stroke-width="2" /></svg>';
        var nextArrow = `<button type="button" class="slick-next" aria-label="Next">${isRtl ? prevArrowSvg : nextArrowSvg}</button>`;
        var prevArrow = `<button type="button" class="slick-prev" aria-label="Previous">${isRtl ? nextArrowSvg : prevArrowSvg}</button>`;

        jQuery('#servicesSlider').slick({
            rtl: isRtl,
            dots: false,
            infinite: false,
            speed: 300,
            slidesToShow: 3,
            slidesToScroll: 1,
            autoplay: false,
            autoplaySpeed: 5000,
            pauseOnHover: true,
            nextArrow: nextArrow,
            prevArrow: prevArrow,
            responsive: [
                {
                    breakpoint: 1024,
                    settings: {
                        slidesToShow: 2,
                        slidesToScroll: 1
                    }
                },
                {
                    breakpoint: 600,
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 1
                    }
                }
            ]
        });
    }
    // Stacked frames slider for services hero (manual sequence animation)
    (function() {
        var container = document.querySelector('[data-services-hero]');
        if (!container) return;
        var frames = Array.prototype.slice.call(container.querySelectorAll('.services-hero__frame'));
        if (frames.length < 3) return;

        // roles per spec: tl (top-left), center, br (bottom-right)
        var order = [0,1,2]; // indexes of frames at roles [tl, center, br]

        var FRAME_W = 300, FRAME_H = 412;
        var positions = { tl: {x:0, y:0}, center: {x:0, y:0}, br: {x:0, y:0} };

        function computePositions() {
            var cw = container.clientWidth;
            var ch = container.clientHeight;
            positions.tl.x = 0; positions.tl.y = 0;
            positions.center.x = Math.max(0, (cw - FRAME_W) / 2);
            positions.center.y = Math.max(0, (ch - FRAME_H) / 2);
            positions.br.x = Math.max(0, cw - FRAME_W);
            positions.br.y = Math.max(0, ch - FRAME_H);
        }

        function setFrame(el, pos, z) {
            el.style.transform = 'translate(' + pos.x + 'px,' + pos.y + 'px)';
            el.style.zIndex = String(z);
            var img = el.querySelector('img');
            if (img) { img.style.width = '100%'; img.style.height = '100%'; img.style.objectFit = 'cover'; }
        }

        function applyRoles() {
            computePositions();
            setFrame(frames[order[0]], positions.tl, 2);
            setFrame(frames[order[1]], positions.center, 3);
            setFrame(frames[order[2]], positions.br, 1);
        }

        // Exact sequence per spec (1..3 are fixed identities):
        // Pos1 [1:tl, 2:center, 3:br] => [0,1,2]
        // Pos2 [2:tl, 1:center, 3:br] => [1,0,2]
        // Pos3 [2:tl, 3:center, 1:br] => [1,2,0]
        // Pos4 [1:tl, 3:center, 2:br] => [0,2,1]
        var sequences = [ [0,1,2], [1,0,2], [1,2,0], [0,2,1] ];
        var state = 0;
        order = sequences[state];
        // prevent initial jump: set positions without transitions, then enable
        container.classList.add('is-init');
        applyRoles();
        requestAnimationFrame(function(){ container.classList.remove('is-init'); });

        setInterval(function(){
            state = (state + 1) % sequences.length;
            order = sequences[state];
            applyRoles();
        }, 2000);

        window.addEventListener('resize', applyRoles);
    })();
});