(function ($) {
    $(document).ready(function () {

        // Bandera para controlar si es una interacción del usuario
        let userInteraction = false;

        // Detectar interacción del usuario en el select
        $(document).on('mousedown', '.wpcf7-form [data-name="titulacion"] select', function () {
            userInteraction = true;
        });

        $(document).on('change','.wpcf7-form [data-name="titulacion"] select',function(){

            // Ejecutar solo si es interacción del usuario
            if (!userInteraction) return;

            userInteraction = false; // Reiniciar la bandera
            
            var titulacion = $(this).find('option:selected').val();

            $.ajax({
                type: "post",
                url: ajax_vars_campuses.url,
                data : {
                    action: ajax_vars_campuses.action,
                    nonce_campuses : ajax_vars_campuses.nonce__campuses,
                    titulacion_escogida: titulacion,
                },
                beforeSend: function(xhr, settings){
                    $('.wpcf7-spinner').css('visibility','visible');
                    $('.wpcf7-submit').css('pointer-events','none');
                    $('.wpcf7-submit').css('opacity','.5');
                },
                error: function(response){
                    console.log(response);
                },
                success: function(result, status, xhr){
                    $('.wpcf7-spinner').css('visibility','hidden');
                    $('.wpcf7-submit').css('pointer-events','all');
                    $('.wpcf7-submit').css('opacity','1');

                    $('.wpcf7-form [data-name="titulacion"] select option:first-child').attr('disabled','true');
                    $('.wpcf7-form [data-name="campus"]').empty();
                    $('.wpcf7-form [data-name="campus"]').html(result);

                    $('.wpcf7-form [data-name="modalidad"] select').each(function() {
                        if ($(this).find('option').length > 1) {
                            $(this).find('option:not(:first)').remove();
                        }
                    });

                }
            });

        });


    });
})(jQuery);