(function ($) {
    $(document).ready(function () {

        const tabs = $(".menu-tabs li a");
        const contents = $(".tab-content");

        function activateTab(hash, scroll) {
            // Desactivar todos los tabs y contenidos
            tabs.parent().removeClass("active");
            contents.removeClass("active");

            // Activar el tab y el contenido asociado
            const activeTab = $(`.menu-tabs li a[href="${hash}"]`);
            const activeContent = $(hash);

            if (activeTab.length && activeContent.length) {
                activeTab.parent().addClass("active");
                activeContent.addClass("active");
            }
            if (scroll && $('.active').length) {
                $('html, body').animate({
                    scrollTop: $('.active').offset().top - 200
                }, 1000); // Adjust duration of the scroll animation as needed
            }
        }

        function getActiveQueryParam() {
            const urlParams = new URLSearchParams(window.location.search);
            return urlParams.get('active');
        }
        const activeParam = getActiveQueryParam();
        

        // Agregar evento de clic a cada enlace
        tabs.on("click", function (event) {
            event.preventDefault(); // Evitar el scroll al hash
            const hash = $(this).attr("href");
            activateTab(hash, false);
            history.pushState(null, "", hash); // Actualizar la URL sin recargar
        });

        // Activar el tab basado en el hash al cargar la página
        if (window.location.hash) {
            activateTab(window.location.hash, true);
        } else {
            // Activar el primer tab por defecto
            activateTab(tabs.first().attr("href"), false);
        }

        // Hide-Show tabs
        
        if(!activeParam) {
            $('.wp-block-columns .s-submenu').each(function() {
                $(this).find('.item[data-id]:first').addClass('active');
            });
            $('.wp-block-columns').each(function() {
                // Find the first '.submenu-item' in this '.wp-block-columns' and add the class
                $(this).find('.submenu-item[id]:first').addClass('visible');
            });
        }else{
            if($('.active').length == 0) {
                if($('.wp-block-columns .s-submenu .item[data-id="'+activeParam+'"]').length) {
                    $('.wp-block-columns .s-submenu .item[data-id="'+activeParam+'"]').addClass('active');
                    $('.wp-block-columns .submenu-item[id="'+activeParam+'"]').addClass('visible');
                    $('html, body').animate({
                        scrollTop: $('.active').offset().top - 200
                    }, 500);
                }else{
                    $('.wp-block-columns .s-submenu').each(function() {
                        $(this).find('.item[data-id]:first').addClass('active');
                    });
                    $('.wp-block-columns').each(function() {
                        // Find the first '.submenu-item' in this '.wp-block-columns' and add the class
                        $(this).find('.tab-content[id]:first').addClass('visible');
                    });
                }
                
            }else{
                if($('.tab-content.visible').length){
                    $('.tab-content.visible').removeClass('visible');
                    $('.tab-content[id="'+activeParam+'"]').addClass('visible');
                    $('html, body').animate({
                        scrollTop: $('.active').offset().top - 200
                    }, 500);
                }else{
                    $('.tab-content[id="'+activeParam+'"]').addClass('visible');
                    $('html, body').animate({
                        scrollTop: $('.active').offset().top - 200
                    }, 500);
                }
            }
           
        }
        

        $('.s-submenu .__items .item').click(function() {
            const that = $(this);
            // Encontrar y almacenar el hermano más cercano que tenga la clase 'active'
            let $tabActiva = that.siblings('.active');
            // Obtener el data-id de la pestaña activa
            const tabActivaID = $tabActiva.attr('data-id');
            // Remover la clase 'active' de la pestaña activa active y del contenido asociado
            $tabActiva.removeClass('active');
            $('#' + tabActivaID).removeClass('visible');
            // Añadir la clase 'active' a la pestaña clickeada y 'visible' al contenido asociado
            that.addClass('active');
            const clickedDataId = that.attr('data-id');
            $('#' + clickedDataId).addClass('visible');
        });
        
    });    

})(jQuery);
