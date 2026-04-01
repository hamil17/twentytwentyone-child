(function ($) {
    $(document).ready(function () {

        let debounceTimer; // Variable para almacenar el temporizador

        $(".searcher-search .field").on("keyup", function(e){

            //si pulso enter se ira a search.php, no hará esta consulta ajax
            if(e.keyCode === 13) {
                e.preventDefault();
                return;
            }

            e.preventDefault();

            clearTimeout(debounceTimer); // Limpia cualquier temporizador previo

            // Configura un nuevo temporizador con un retraso de 1 segundo
            debounceTimer = setTimeout(function () {
                var palabra = $('.searcher-search .field').val();

                $.ajax({
                    type: "post",
                    url: ajax_vars_resultados_search.url,
                    data : {
                        action: ajax_vars_resultados_search.action,
                        nonce_resultados_search : ajax_vars_resultados_search.nonce__resultados__search,
                        keyword: palabra,
                    },
                    error: function(response){
                        console.log(response);
                        console.log('error ajax');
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
            }, 1000); // 1000 ms = 1 segundo

        });
        
    });
})(jQuery);