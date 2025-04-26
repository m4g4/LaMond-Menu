/* Header colors */
header.lamond-menu .header-container {
	background: #f3f1f1;
	border-bottom: 1px solid #FDD2BB;
}

/* Header content width and height */
header.lamond-menu .header-wrapper {
	max-width: 1200px;
	height: 87px;
}

/* Margin element on non-body pages. Has to be the same as previous height. */
body:not(.home) .lamond-menu-margin {
    height: 87px;
}

/* Header transparent height */
header.lamond-menu.header-transparent .header-wrapper {
    height: 100px;
}

/* Header sticky background color */
header.lamond-menu.header-sticky .header-container {
    background-color: #f3f1f1;
}

/* Height of the image */
header.lamond-menu .title-logo img {
    height: 80px;
}

/* Height of menu list item */
header.lamond-menu nav.navbar>ul>li {
    height: 80px;
}

/* Anchor properties for sticky header */
header.lamond-menu nav.navbar>ul>li>a {
    font-size: 16px;
    color: #5a5a5a;
}

/* Anchor properties for transparent header */
header.lamond-menu.header-transparent nav.navbar>ul>li>a {
    color: #ffffff;
}

/* Color of item on hover */
header.lamond-menu nav.navbar li a:hover,
header.lamond-menu nav.navbar li:hover>a,
header.lamond-menu nav.navbar li.current-menu-item>a,
header.lamond-menu nav.navbar li.current-menu-parent>a,
header.lamond-menu.header-transparent nav.navbar>ul>li>a:hover {
    color: #bfcb52;
}

/* Sub-menu styles */
header.lamond-menu nav.navbar li ul {
	background: #656567;
    border-top: 3px solid #bfcb52;
}

/* Anchors in sub-menu styles */
header.lamond-menu nav.navbar li ul li a {
    color: #c8c8cd;
    border-bottom: 1px dotted rgba(110, 110, 111, 1);
    line-height: 1.4;
    font-size: 12px;
}

/* Anchors hover in sub-menu styles */
header.lamond-menu nav.navbar li ul a:hover {
    color: #bfcb52;
}

/* Color of the cart on sticky menu */
header.lamond-menu .screen .lamond-menu-minicart > a {
    color: #5a5a5a;
}

/* Left divider between menu and the cart */
header.lamond-menu.header-transparent .screen .lamond-menu-minicart {
    border-color: #f3f1f1;
}

/* Color of the cart on transparent menu */
header.lamond-menu.header-transparent .screen .lamond-menu-minicart > a {
    color: #f3f1f1;
}

/* Cart hovered content panel */
header.lamond-menu .screen .lamond-menu-dropdown-menu-panel {
	background-color: #f2f2f2;
}

/* Mobile menu */
.lamond-mobile-menu {
    width: 220px;
    background-color: #ffffff;
}

/* Anchor of the mobile menu */
.lamond-mobile-menu nav.mobile-navbar ul li a {
    border-bottom: 1px dotted rgba(90, 90, 90, 1);
}

/* Anchor in mobile menu */
.lamond-mobile-menu nav.mobile-navbar>ul>li>a {
    color: #5a5a5a;
}

/* Active and hovered anchor in mobile menu */
.lamond-mobile-menu nav.mobile-navbar li a:hover,
.lamond-mobile-menu nav.mobile-navbar li.current-menu-item>a,
.lamond-mobile-menu nav.mobile-navbar li.current-menu-parent>a {
    color: #bfcb52;
}

/* Bottom border of sub-menu */
.lamond-mobile-menu nav.mobile-navbar li ul li a {
    line-height: 1.4;
    font-size: 11px;
    border-bottom: 1px dotted rgba(110, 110, 111, 1);
}

/* Hovered anchor in mobile sub-menu */
.lamond-mobile-menu nav.mobile-navbar li ul a:hover {
    color: #bfcb52;
}

/* Color of the hamburger icon */
header.lamond-menu .nav_more {
    font-size: 24px;
    color: #686868;
}

/* Color of the hamburger icon in transparent mode */
header.lamond-menu.header-transparent .nav_more {
    color: #ffffff;
}

/*  Cart counter */
header.lamond-menu .lamond-menu-minicart .lm-cart-counter, 
.lamond-mobile-menu .lamond-menu-minicart .lm-cart-counter {
    font-size: 0.8em;
    line-height: 1.2em;
    width: 16px;
    height: 16px;
    color: #ffffff;
    background-color: #a4b01e;
}

/* MINICART CONTENT PANEL */
header.lamond-menu .screen .lamond-menu-dropdown-menu-panel {
    background-color: #f2f2f2;
}

header.lamond-menu .screen .lamond-menu-dropdown-menu .woocommerce-mini-cart__buttons a.checkout {
    background-color: #f6a71d;
}

header.lamond-menu .screen .lamond-menu-dropdown-menu .woocommerce-mini-cart__buttons a {
    background-color: #a4b01e;
    font-weight: bold;
    font-size: 0.8em;
}

/* Mobile menu Close icon */
.lamond-mobile-menu .close_panel i {
    font-size: 24px;
}