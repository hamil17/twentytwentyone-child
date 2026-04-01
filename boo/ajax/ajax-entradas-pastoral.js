(function ($) {
    $(document).ready(function () {

        $(document).on('click','.tabs-entradas-pastoral li',function(){

            $(this).removeClass('active');
            $(this).addClass('active');
            
            var id_categoria = $(this).attr('id');

            $.ajax({
                type: "post",
                url: ajax_vars_entradas_pastoral.url,
                data : {
                    action: ajax_vars_entradas_pastoral.action,
                    id_categoria: id_categoria,
                },
                beforeSend: function(xhr, settings){
                    
                },
                error: function(response){
                    console.log(response);
                },
                success: function(result, status, xhr){
                    $('.entradas-pastoral .swiper-wrapper').html(result);
                }
            });

        });


    });
})(jQuery);