(function ($) {
    $(document).ready(function () {

        //pincho en borrar filtros
        $("#filtros .button").click(function(){
            $('.contenedor-resultados .izq input').prop('checked', false);
            $('.contenedor-resultados .contenidos span').removeClass('activo');
            $('.contenedor-resultados .contenidos span:first-child').addClass('activo');
            peticion_ajax('todos');
        });

        //pincho en un checkbox de la barra lateral
        $(".contenedor-resultados [type='checkbox']").change(function(e){
            e.preventDefault();
            
            var checkboxesVacios = $(".contenedor-resultados [type='checkbox']:checked").length === 0;
    
            if (checkboxesVacios) {
                // location.reload();
                $(".form-buscador").trigger("submit");
            } else {
                var contenido2 = $('.contenedor-resultados .contenidos .activo').attr('id');
                peticion_ajax(contenido2);
            }
        });

        //pincho en una de las 3 tabs
        $(".contenedor-resultados .contenidos span").click(function(){
            // comprobar_checks_vacios();
            $('.contenedor-resultados .contenidos span').removeClass('activo');
            $(this).addClass('activo');
            var contenido3 = $(this).attr('id');
            peticion_ajax(contenido3);
        });

        //pincho en la paginacion
        $('body').on('click', '.paginacion a.page-numbers', function(e){
            e.preventDefault();
    
            var contenido_activo = $('.contenedor-resultados .contenidos .activo').attr('id');
            var numero_clicado = parseInt($(this).text());
            var pagina_activa;
    
            pagina_activa = parseInt($('.paginacion .current').text());

            $('.paginacion .page-numbers').removeClass('current');
            $(this).addClass('current');
    
            if($(this).hasClass('prev')){
                if(pagina_activa == 1){
                    peticion_ajax(contenido_activo, pagina_activa);
                }else{
                    peticion_ajax(contenido_activo, --pagina_activa);
                }
            }else if($(this).hasClass('next')){
                // console.log(pagina_activa);
                // console.log(++pagina_activa);
                peticion_ajax(contenido_activo, ++pagina_activa);
            }else{
                peticion_ajax(contenido_activo, numero_clicado);
            }
    
        });

        function peticion_ajax(contenido, paged){

            var titulaciones = new Array();
            var areas = new Array();
            var campuses = new Array();
            var modalidades = new Array();

            // var palabra = window.location.href;
            // palabra = palabra.split('=');
            // palabra = palabra[1];

            var searchParams = new URLSearchParams(window.location.search); // Obtener parámetros de la URL
            var palabra = searchParams.get('s'); // Capturar el parámetro 's'

            // console.log(palabra);

            $('.contenedor-resultados .titulaciones-lista input:checked').each(function() {
                var titulacion = $(this).attr('name');
                titulaciones.push(titulacion);
            });

            $('.contenedor-resultados .areas-lista input:checked').each(function() {
                var area = $(this).attr('name');
                areas.push(area);
            });

            $('.contenedor-resultados .campuses-lista input:checked').each(function() {
                var campus = $(this).attr('name');
                campuses.push(campus);
            });

            $('.contenedor-resultados .modalidades-lista input:checked').each(function() {
                var modalidad = $(this).attr('name');
                modalidades.push(modalidad);
            });

            $.ajax({
                type: "post",
                url: ajax_vars_filtros.url,
                data : {
                    action: ajax_vars_filtros.action,
                    nonce_filtros : ajax_vars_filtros.nonce__filtros,
                    is_search: true,
                    datos_titulaciones: titulaciones,
                    datos_areas: areas,
                    datos_campuses: campuses,
                    datos_modalidades: modalidades,
                    contenido_activo: contenido,
                    pagina: paged,
                    keyword: palabra,
                },
                error: function(response){
                    console.log('error');
                },
                success: function(result, status, xhr){
                    //console.log('exito');
                    $('.resultados').empty();
                    $('.resultados').hide();

                    $('.resultados').html(result);

                    // var pagina = $('.paginacion').attr('id');
                    // $('.paginacion .pages a').removeClass('active');
                    // $('.paginacion .pages a').eq(pagina-1).addClass('active');

                    $('.resultados').fadeIn();

                    var cantidad_resultados = $('.numero-resultados-filtrado').text();
                    $('.clave-resultados span').text('Se han encontrado '+cantidad_resultados+' resultados');

                    $('html, body').animate({
                        scrollTop: $('.contenedor-buscador').offset().top - 250
                    }, 1000);

                }
            });

        }
        
    });
})(jQuery);