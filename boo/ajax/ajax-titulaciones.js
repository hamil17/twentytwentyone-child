(function ($) {
    $(document).ready(function () {

        $(document).on('change','.wpcf7-form [data-name="tipo"] select',function(){
            
            var tipo = $(this).find('option:selected').val();

            $.ajax({
                type: "post",
                url: ajax_vars_titulaciones.url,
                data : {
                    action: ajax_vars_titulaciones.action,
                    nonce_titulaciones : ajax_vars_titulaciones.nonce__titulaciones,
                    tipo_escogido: tipo,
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

                    $('.wpcf7-form [data-name="tipo"] select option:first-child').attr('disabled','true');
                    $('.wpcf7-form [data-name="titulacion"]').empty();
                    $('.wpcf7-form [data-name="titulacion"]').html(result);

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