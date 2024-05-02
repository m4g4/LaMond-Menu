function f($) {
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
            this.initNavMoreClickHandler();
            this.toggleNavbarTransparency();
        },

        'initNavMoreClickHandler': function () {
            var bVisible = false;
            $(".nav_more").click(function () {
                if (bVisible == true) {
                    $('nav.mobile-navbar').css({ 'display': 'none' });
                    $('.nav_more a').css({ 'background': '' });
                    bVisible = false;
                    $('.lamond-menu.header-sticky').removeClass('menu-open');
                    if ($('.lamond-menu.header-sticky.scrolled').length === 0) {
                        $('.lamond-menu.header-sticky').addClass('header-transparent');
                        $('.lamond-menu.header-sticky').removeClass('header-sticky');
                    }
                } else {
                    $('.lamond-menu nav.mobile-navbar').css({ 'display': 'block' });
                    $('.lamond-menu .nav_more a').css({ 'background': '#FACBB6' });
                    bVisible = true;
                    if ($('.lamond-menu.header-transparent').length > 0) {
                        $('.lamond-menu.header-transparent').addClass('header-sticky menu-open');
                        $('.lamond-menu.header-transparent').removeClass('header-transparent');
                    }
                }
            });
        },

        'attachScrollNavbarTransparency': function () {
            var toggleTransparency = utils.debounce(this.toggleNavbarTransparency, 17);
            $(window).on(
                'scroll', toggleTransparency
            );
        },

        'toggleNavbarTransparency': function () {
            var navbarHome = $('.home header.lamond-menu');
            if (navbarHome.length === 0) {
                return;
            }
            headerWithTopbar = 80;

            if ($(document).scrollTop() > headerWithTopbar) {
                navbarHome.addClass('scrolled');
                if ($('.lamond-menu.header-transparent')) {
                    navbarHome.removeClass('header-transparent');
                    navbarHome.addClass('header-sticky');
                }
            } else {
                navbarHome.removeClass('scrolled');
                if ($('.lamond-menu.header-sticky.menu-open').length === 0) {
                    navbarHome.addClass('header-transparent');
                    navbarHome.removeClass('header-sticky');
                }
            }
        }
    }

    $(document).ready(function () {
        navigation.init();
    });
} (jQuery);
