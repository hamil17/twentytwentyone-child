(function ($) {
    $(document).ready(function () {

        // Bandera para controlar si es una interacción del usuario
        let userInteraction = false;

        // Detectar interacción del usuario en el select
        $(document).on('mousedown', '.wpcf7-form [data-name="campus"] select', function () {
            userInteraction = true;
        });

        $(document).on('change','.wpcf7-form [data-name="campus"] select',function(){

            // Ejecutar solo si es interacción del usuario
            if (!userInteraction) return;

            userInteraction = false; // Reiniciar la bandera
            
            var campus = $(this).find('option:selected').val();
            var campus_nombre = $(this).find('option:selected').text();

            $.ajax({
                type: "post",
                url: ajax_vars_modalidades.url,
                data : {
                    action: ajax_vars_modalidades.action,
                    nonce_modalidades : ajax_vars_modalidades.nonce__modalidades,
                    campus_escogido: campus,
                    campus_nombre: campus_nombre,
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

                    $('.wpcf7-form [data-name="campus"] select option:first-child').attr('disabled','true');
                    $('.wpcf7-form [data-name="modalidad"]').empty();
                    $('.wpcf7-form [data-name="modalidad"]').html(result);

                }
            });

        });


    });
})(jQuery);