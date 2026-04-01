(function ($) {
    $(document).ready(function () {

        $(".site-footer .menu .menu-item-has-children").append("<div class='custom-toggle-menu'></div>");

        $(".custom-toggle-menu").click(function(){
            if ($(window).width() <= 781) {
                $(this).toggleClass("custom-toggle-menu--active");
                $(this).siblings(".sub-menu").fadeToggle();
            }
        });

    });    
})(jQuery);