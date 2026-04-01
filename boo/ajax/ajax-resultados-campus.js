(function ($) {
    $(document).ready(function () {

        let debounceTimer;

        $(".searcher-campus .field").on("keyup", function(e){
            if(e.keyCode === 13) {
                e.preventDefault();
                return;
            }
            e.preventDefault();
            
            clearTimeout(debounceTimer);
            
            debounceTimer = setTimeout(function() {
                resultados_predictivos_campus();
            }, 800);
        });

        $('.searcher-campus .select-tipo').change(function(){
            resultados_predictivos_campus();
        });

        $('.searcher-campus .select-modalidad').change(function(){
            resultados_predictivos_campus();
        });
        
        function resultados_predictivos_campus(){

            var palabra = $('.searcher-campus .field').val();
            var tipo = $('.select-tipo option:selected').val() || "";
            var modalidad = $('.select-modalidad option:selected').val() || "";
            var campus = $('.searcher-campus [name="campus"]').val();

            $.ajax({
                type: "post",
                url: ajax_vars_resultados_campus.url,
                data : {
                    action: ajax_vars_resultados_campus.action,
                    nonce_resultados_campus : ajax_vars_resultados_campus.nonce__resultados__campus,
                    keyword: palabra,
                    tipo: tipo,
                    modalidad: modalidad,
                    campus: campus,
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