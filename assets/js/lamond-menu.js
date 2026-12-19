(function($){
    var CONFIG = {
        'scrollDebounce': 100,
        'resizeDebounce': 100,
        'mobileBreakpoint': 768,
        'headerScrollThreshold': 80,
        'spinnerTimeout': 5000
    };

    var utils = {
        'debounce': function (func, wait, immediate) {
            var timeout;
            return function () {
                var context = this, args = arguments;
                var later = function () {
                    timeout = null;
                    if (!immediate) {
                        func.apply(context, args);
                    }
                };
                var callNow = immediate && !timeout;
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
                if (callNow) {
                    func.apply(context, args);
                }
            };
        },
        'hasCartCookie': function () {
            return /(?:^|;\s*)(woocommerce_items_in_cart=1|woocommerce_cart_hash=)/.test(document.cookie || '');
        }
    };

    var navigation = {
        'init': function () {
            this.attachScrollNavbarTransparency();
            this.attachResizeObserver();
            this.initNavMoreClickHandler();
            this.toggleNavbarTransparency();
            this.initCollapseHandlers();
            this.initCloseMobileNavigationHandler();
        },

        'initNavMoreClickHandler': function () {
            var self = this;
            $(".lamond-menu .nav_more").click(function (event) {
                event.preventDefault();
                if (self.isMobileMenuOpen()) {
                    self.closeMobileMenu();
                } else {
                    self.openMobileMenu();
                }
            });
        },

        'initCollapseHandlers': function () {
            $(".lamond-mobile-menu .mobile-navbar > ul li.menu-item-has-children > a").click(function (event) {
                event.preventDefault();
                if ($(this).parent().hasClass('expanded')) {
                    $(this).parent().removeClass('expanded');
                } else {
                    $(this).parent().addClass('expanded');
                }
            });
        },

        'initCloseMobileNavigationHandler': function () {
            var self = this;
            var isTarget = function (eventTarget, target) {
                return target.is(eventTarget) || target.has(eventTarget).length > 0;
            };

            $(document).on("click", function(event){
                var navigation = $(".lamond-mobile-menu");
                var navigationBtn = $(".lamond-menu .nav_more");
              
                if (!isTarget(event.target, navigation) && !isTarget(event.target, navigationBtn)) {
                    self.closeMobileMenu();
                }
            });

            $('.lamond-mobile-menu .close_panel').on("click", function(event){
                self.closeMobileMenu();
            });
        },

        'isMobileMenuOpen': function () {
            return $('.lamond-mobile-menu').hasClass('menu-open');
        },

        'openMobileMenu': function () {
			if (!$('.lamond-mobile-menu').hasClass('menu-activated'))
				$('.lamond-mobile-menu').addClass('menu-activated');
			
            $('.lamond-mobile-menu').addClass('menu-open');
            $('.lamond-mobile-menu .close_icon').addClass('animate__animated animate__fadeInRight');
            $('.lamond-mobile-menu .mobile-navbar').addClass('animate__animated animate__fadeInRight');
            $('.lamond-mobile-menu .lamond-menu-icons').addClass('animate__animated animate__fadeInUp');
        },

        'closeMobileMenu': function () {
            $('.lamond-mobile-menu').removeClass('menu-open');
            $('.lamond-mobile-menu .close_icon').removeClass('animate__animated animate__fadeInRight');
            $('.lamond-mobile-menu .mobile-navbar').removeClass('animate__animated animate__fadeInRight');
            $('.lamond-mobile-menu .lamond-menu-icons').removeClass('animate__animated animate__fadeInUp');
        },

        'attachScrollNavbarTransparency': function () {
            var toggleTransparency = utils.debounce(this.toggleNavbarTransparency, CONFIG.scrollDebounce);
            $(window).on(
                'scroll', toggleTransparency
            );
        },

        'attachResizeObserver': function () {
            var self = this;

            var setMobileMenuHeight = function() {
                $(".lamond-mobile-menu").css("min-height", window.innerHeight + "px");
                $(".lamond-mobile-menu").css("max-height", window.innerHeight + "px");
            };

            var toggleResize = utils.debounce(function () {
                if (self.isMobileMenuOpen()) {
                    if ($(window).width() >= CONFIG.mobileBreakpoint) {
                        self.closeMobileMenu();
                    }
                } else {
                    setMobileMenuHeight();
                }
            }, CONFIG.resizeDebounce);

            $(window).on(
                'resize', toggleResize
            );

            setMobileMenuHeight();
        },

        'toggleNavbarTransparency': function () {
            var navbarHome = $('.home header.lamond-menu');
            if (navbarHome.length === 0) {
                return;
            }
            const headerWithTopbar = CONFIG.headerScrollThreshold;

            if ($(document).scrollTop() > headerWithTopbar) {
                navbarHome.addClass('scrolled');
                if ($('.lamond-menu.header-transparent').length > 0) {
                    navbarHome.removeClass('header-transparent');
                    navbarHome.addClass('header-sticky');
                }
            } else {
                navbarHome.removeClass('scrolled');
                if ($('.lamond-menu.header-sticky').length > 0) {
                    navbarHome.addClass('header-transparent');
                    navbarHome.removeClass('header-sticky');
                }
            }
        }
    };

    var cart = {
        'init': function () {
            this.attachEventListeners();
            this.refreshIfNeeded();
        },

        'refreshIfNeeded': function () {
            var miniCartElem = $('.lamond-menu-minicart');
            if (!miniCartElem.length || !utils.hasCartCookie()) {
                return;
            }
            $(document.body).trigger('wc_fragment_refresh');
        },

        'attachEventListeners': function () {
            const miniCartElem = $('.lamond-menu-minicart');
            if ( !miniCartElem.length ) {
 		        return;
 	        }
            let spinnerTimeout = null;
 	        $(document.body)
 	        	.on('wc_fragment_refresh updated_wc_div', function () {
 	        		miniCartElem.addClass('lamond-menu-cart-loading');

                    clearTimeout(spinnerTimeout);
 		            spinnerTimeout = setTimeout(function () {
 			            miniCartElem.removeClass('lamond-menu-cart-loading');
 		            }, CONFIG.spinnerTimeout);
 	        	})
 	        	.on('wc_fragments_refreshed wc_fragments_loaded', function () {
 	        		miniCartElem.removeClass('lamond-menu-cart-loading');
                   clearTimeout(spinnerTimeout);
 	        	});
        }
    };

    $(document).ready(function () {
        navigation.init();
        cart.init();
    });

})(jQuery);
