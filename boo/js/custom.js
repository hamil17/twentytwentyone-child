(function ($) {
    $(document).ready(function () {

        console.log("\n %c Hecho con ♥ por Buleboo Estudio %c %c 🐼  %c https://buleboo.es/ %c %c \n\n", "color: #434343; background: #2EF8A0; padding:5px 0;", "background: #fff; padding:5px 0;", "background: #fff; padding:5px 0;", "color: #434343; background: #1c1c1c; padding:5px 0;", "background: #fff; padding:5px 0;", "color: #2EF8A0; background: #fff; padding:5px 0;");

        // FUNCIONALIDAD COMPONENTE VIDEO BANNER
        $('.video-banner').on('click', function () {
            const videoSrc = $(this).data('video-src');
            $(this).find('.video-banner__preview').hide();
            $(this).find('.video-banner__container iframe').attr('src', `${videoSrc}?autoplay=1`).show();
        });

        // botón filtros
        $('.izq .close-filters').on('click', function(){
            $('.contenedor-resultados .izq').hide();
        });
        $('.filters .button').on('click', function(){
            $('.contenedor-resultados .izq').show();
        });
        $('.apply-filters .button').on('click', function(){
            $('.contenedor-resultados .izq').hide();
        });

        
        //sidebar de las entradas
        $('.entry-categories__item .entry-categories__tab').on('click', function(){
            if($(this).parent().hasClass('active')){
                $(this).parent().removeClass('active');
            }else{
                $(this).parent().addClass('active');
            }
        });

        //que el ver todos de los resultados predictivos funcione como la lupa de buscar
        $('body').on('click', '.searcher__resultados-predictivos .wp-block-button a', function(e){
            e.preventDefault();
            $(".form-buscador").trigger("submit");
        });
       
        // quita el click que va al enlace de campus en mobile
        if (window.innerWidth <= 767) {
            $(".menu-top-mobile > .sub-menu > li > a").on("click", function (e) {
                e.preventDefault();
            });
        }


    });    
})(jQuery);



