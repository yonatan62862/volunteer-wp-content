/**
 * Main JavaScript File
 */

(function ($) {
    'use strict';

    const VolunteerTheme = {

        /**
         * Initialize all functions
         */
        init: function () {
            this.mobileMenu();
            this.smoothScroll();
            this.lazyLoadImages();
            this.animateOnScroll();
        },

        /**
         * Mobile Menu Toggle
         */
        mobileMenu: function () {
            const toggle = $('.mobile-menu-toggle');
            const nav = $('.main-navigation');

            toggle.on('click', function () {
                const isExpanded = $(this).attr('aria-expanded') === 'true';

                $(this).attr('aria-expanded', !isExpanded);
                nav.toggleClass('is-open');
                $('body').toggleClass('menu-open');
            });

            // Close menu on escape key
            $(document).on('keydown', function (e) {
                if (e.key === 'Escape' && nav.hasClass('is-open')) {
                    toggle.trigger('click');
                }
            });
        },

        /**
         * Smooth Scroll for Anchor Links
         */
        smoothScroll: function () {
            $('a[href^="#"]').on('click', function (e) {
                const target = $(this.getAttribute('href'));

                if (target.length) {
                    e.preventDefault();

                    $('html, body').animate({
                        scrollTop: target.offset().top - 100
                    }, 600);
                }
            });
        },

        /**
         * Lazy Load Images
         */
        lazyLoadImages: function () {
            if ('IntersectionObserver' in window) {
                const imageObserver = new IntersectionObserver((entries, observer) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            const img = entry.target;
                            img.src = img.dataset.src;
                            img.classList.add('loaded');
                            observer.unobserve(img);
                        }
                    });
                });

                document.querySelectorAll('img[data-src]').forEach(img => {
                    imageObserver.observe(img);
                });
            }
        },

        /**
         * Animate Elements on Scroll
         */
        animateOnScroll: function () {
            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('fade-in');
                        }
                    });
                }, {
                    threshold: 0.1
                });

                document.querySelectorAll('.day-card').forEach(card => {
                    observer.observe(card);
                });
            }
        }
    };

    // Initialize on document ready
    $(document).ready(function () {
        VolunteerTheme.init();
    });

})(jQuery);