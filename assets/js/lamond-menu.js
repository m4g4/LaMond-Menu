(function($){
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
        }
    }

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
            $(".lamond-menu .nav_more").click(function () {
                if (self.isMobileMenuOpen()) {
                    self.closeMobileMenu();
                } else {
                    self.openMobileMenu();
                }
            });
        },

        'initCollapseHandlers': function () {
            $(".lamond-mobile-menu .mobile-navbar > ul li.menu-item-has-children a").click(function () {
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
            }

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
            $('.lamond-mobile-menu .lamond-menu-minicart').addClass('animate__animated animate__fadeInUp');
        },

        'closeMobileMenu': function () {
            $('.lamond-mobile-menu').removeClass('menu-open');
            $('.lamond-mobile-menu .close_icon').removeClass('animate__animated animate__fadeInRight');
            $('.lamond-mobile-menu .mobile-navbar').removeClass('animate__animated animate__fadeInRight');
            $('.lamond-mobile-menu .lamond-menu-minicart').removeClass('animate__animated animate__fadeInUp');
        },

        'attachScrollNavbarTransparency': function () {
            var toggleTransparency = utils.debounce(this.toggleNavbarTransparency, 17);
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
                    if ($(window).width() >= 768) {
                        self.closeMobileMenu();
                    }
                }
                setMobileMenuHeight();
            }, 50);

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
            headerWithTopbar = 80;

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
    }

    $(document).ready(function () {
        navigation.init();
    });
})(jQuery);
