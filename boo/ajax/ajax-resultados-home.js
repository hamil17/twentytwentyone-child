(function ($) {
    $(document).ready(function () {

        let debounceTimer;

        $(".searcher-home .field").on("keyup", function(e){
            if(e.keyCode === 13) {
                e.preventDefault();
                return;
            }
            e.preventDefault();
            
            clearTimeout(debounceTimer);
            
            debounceTimer = setTimeout(function() {
                resultados_predictivos_home();
            }, 800);
        });

        $('.searcher-home .select-tipo').change(function(){
            resultados_predictivos_home();
        });

        $('.searcher-home .select-modalidad').change(function(){
            resultados_predictivos_home();
        });
        
        function resultados_predictivos_home(){

            var palabra = $('.searcher-home .field').val();
            var tipo = $('.select-tipo option:selected').val() || "";
            var modalidad = $('.select-modalidad option:selected').val() || "";

            $.ajax({
                type: "post",
                url: ajax_vars_resultados_home.url,
                data : {
                    action: ajax_vars_resultados_home.action,
                    nonce_resultados_home : ajax_vars_resultados_home.nonce__resultados__home,
                    keyword: palabra,
                    tipo: tipo,
                    modalidad: modalidad,
                },
                error: function(response){
                    console.log(response);
                },
                success: function(result, status, xhr){
                    $('.searcher__resultados-predictivos').empty();
                    $('.searcher__resultados-predictivos').html(result);
                    $('.searcher__resultados-predictivos').addClass('show');

                    if($('.keyword').length > 0){
                        $('.searcher__resultados-predictivos').empty();
                        $('.searcher__resultados-predictivos').removeClass('show');
                    }
                }
            });
        }

    });
})(jQuery);