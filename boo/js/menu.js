(function ($) {
    function setupMenu() {
        if (window.innerWidth <= 1280) {
            if (!$('#mega-menu-primary .mb-lg').length) {
                $('header.site-header nav.primary-navigation #mega-menu-wrap-primary ul#mega-menu-primary>li.mega-menu-item>ul.mega-sub-menu > li.mega-menu-row').prepend(`
                    <div class="mb-lg">
                        <span class="button submenu-show">
                            <span>
                                <svg width="16" height="17" viewBox="0 0 16 17" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.31333 5.12882C6.40812 5.0405 6.53348 4.99242 6.66301 4.99471C6.79255 4.99699 6.91614 5.04947 7.00775 5.14108C7.09936 5.23268 7.15183 5.35627 7.15412 5.48581C7.1564 5.61534 7.10832 5.74071 7.02 5.83549L6.31333 5.12882ZM4 8.14882L3.64667 8.50216C3.6002 8.45572 3.56334 8.40059 3.5382 8.33991C3.51305 8.27922 3.50011 8.21418 3.50011 8.14849C3.50011 8.0828 3.51305 8.01776 3.5382 7.95707C3.56334 7.89639 3.6002 7.84126 3.64667 7.79482L4 8.14882ZM7.02 10.4622C7.10832 10.5569 7.1564 10.6823 7.15412 10.8118C7.15183 10.9414 7.09936 11.065 7.00775 11.1566C6.91614 11.2482 6.79255 11.3007 6.66301 11.3029C6.53348 11.3052 6.40812 11.2571 6.31333 11.1688L7.02 10.4622ZM12 7.64882C12.1326 7.64882 12.2598 7.7015 12.3536 7.79527C12.4473 7.88904 12.5 8.01621 12.5 8.14882C12.5 8.28143 12.4473 8.40861 12.3536 8.50238C12.2598 8.59614 12.1326 8.64882 12 8.64882V7.64882ZM7.02 5.83549L4.35333 8.50216L3.64667 7.79482L6.31333 5.12882L7.02 5.83549ZM4.35333 7.79482L7.02 10.4615L6.31333 11.1688L3.64667 8.50216L4.35333 7.79482ZM4 7.64882H12V8.64882H4V7.64882Z" fill="#212427" fill-opacity="0.88"></path></svg>
                                Volver al inicio
                            </span>
                        </span>
                    </div>`);

                $('header.site-header nav.primary-navigation #mega-menu-wrap-primary ul#mega-menu-primary>li.mega-menu-item>ul.mega-sub-menu .button').on('click', function() {
                    $(this).closest('.mega-toggle-on').removeClass('mega-toggle-on');
                });
            }

            if (!$('#menu-mobile-bottom').length) {
                // Creo una caja y añado en una caja el menu cta
                $('<div id="menu-mobile-bottom"></div>').appendTo('#mega-menu-primary');
                $('#mega-menu-primary .menu-cta').clone().appendTo('#menu-mobile-bottom');
                // creo una caja yañado el menu top
                $('<div class="menu-top-mobile"></div>').appendTo('#menu-mobile-bottom');
                $('#menu-menu-top  > .menu-top-left > .sub-menu').clone().appendTo('#mega-menu-primary .menu-top-mobile');
                $('#menu-menu-top > .menu-top-right > .sub-menu').clone().appendTo('#mega-menu-primary .menu-top-mobile');
                // console.log('estas en mobile');
            }
        }
    }
    $(document).ready(setupMenu);
    $(window).on('resize', setupMenu);

})(jQuery);