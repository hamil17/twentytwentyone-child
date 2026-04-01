<?php 
// query para obtener testimoniales relacionados con la página actual
$args = array(
    'post_type' => 'testimonial',             // Tipo de post
    'meta_key'    => 'curso-relacionado',     // Meta key relacionado con el curso
    'meta_value'  => $curso_actual_id  // ID de la página actual
);

$query_testimoniales_curso = new WP_Query( $args );

// Para comprobar si se encontraron testimoniales relacionados y que sino no se pinte nada
if ( $query_testimoniales_curso->have_posts() ) {
?>
    <div class="wp-block-cover alignfull is-light is-style-default">
        <span aria-hidden="true" class="wp-block-cover__background has-white-background-color has-background-dim"> </span>
        <img width="1440" height="568" class="wp-block-cover__image-background wp-image-464" alt="Historias de CEU FP" src="/wp-content/uploads/backgorund-testimonial.png" data-object-fit="cover" srcset="/wp-content/uploads/backgorund-testimonial.png 1440w, /wp-content/uploads/backgorund-testimonial-768x303.png 768w" sizes="auto, (max-width: 1440px) 100vw, 1440px">
        <section class="wp-block-cover__inner-container is-layout-constrained wp-block-cover-is-layout-constrained">
            <div class="wp-block-columns is-layout-flex wp-container-core-columns-is-layout-11 wp-block-columns-is-layout-flex">
                <div class="wp-block-column is-layout-flow wp-block-column-is-layout-flow">
                    <h3 class="wp-block-heading has-text-align-center"><?php echo __('Tus compañeros en ', 'CEUFP'); echo $titulo_curso; ?></h3>
                </div>
            </div>
            <div class="swiper swiper-testimonial swiper-initialized swiper-horizontal swiper-backface-hidden">
                <div class="swiper-wrapper">
                    <?php 
                    //Para recorrer los testimoniales encontrados
                    while ( $query_testimoniales_curso->have_posts() ) {
                        $query_testimoniales_curso->the_post();
                    ?>
                        <div class="swiper-slide">
                            <?= render_testimonial($testimonial); ?>
                        </div>
                    <?php } ?>
                </div>
                <!-- Paginacion -->
                <div class="swiper-testimonial__pagination swiper-pagination-clickable swiper-pagination-bullets swiper-pagination-horizontal"></div>
                <!-- Botones de navegación -->
                <div class="swiper-testimonial__button-prev" tabindex="0" role="button" aria-label="Previous slide" aria-controls="swiper-wrapper-e4b4ab3567b75234" aria-disabled="false">
                    <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="48" height="48" rx="4" fill="#D1E6E8"></rect><rect x="48" y="48" width="48" height="48" rx="4" transform="rotate(-180 48 48)" fill="#D1E6E8"></rect><path d="M29.172 33.062C29.295 33.2159 29.3866 33.3925 29.4413 33.5818C29.4961 33.7711 29.5131 33.9693 29.4913 34.1652C29.4694 34.361 29.4093 34.5506 29.3142 34.7232C29.2191 34.8958 29.0909 35.0479 28.937 35.171C28.7831 35.294 28.6064 35.3856 28.4172 35.4404C28.2279 35.4951 28.0296 35.5121 27.8338 35.4903C27.638 35.4685 27.4483 35.4083 27.2758 35.3132C27.1032 35.2181 26.951 35.0899 26.828 34.936L29.172 33.062ZM20 24L18.828 24.938C18.6152 24.672 18.4993 24.3416 18.4993 24.001C18.4993 23.6604 18.6152 23.33 18.828 23.064L20 24ZM26.828 13.062C26.9496 12.904 27.1015 12.7719 27.2747 12.6733C27.448 12.5747 27.6392 12.5117 27.8371 12.4878C28.035 12.464 28.2357 12.4798 28.4274 12.5344C28.6191 12.589 28.7981 12.6813 28.9537 12.8058C29.1094 12.9304 29.2386 13.0847 29.3339 13.2598C29.4293 13.4349 29.4887 13.6272 29.5089 13.8255C29.529 14.0239 29.5094 14.2242 29.4512 14.4149C29.393 14.6055 29.2974 14.7827 29.17 14.936L26.828 13.062ZM26.828 34.936L18.828 24.938L21.17 23.062L29.17 33.062L26.828 34.936ZM18.828 23.064L26.828 13.062L29.172 14.936L21.172 24.936L18.828 23.064Z" fill="#007EA8"></path></svg>
                </div>
                <div class="swiper-testimonial__button-next">
                    <svg width="48" height="49" viewBox="0 0 48 49" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect y="0.619629" width="48" height="48" rx="4" fill="#D1E6E8"/>
                    <path d="M18.8289 15.5576C18.7059 15.4037 18.6144 15.2271 18.5596 15.0378C18.5048 14.8485 18.4878 14.6503 18.5096 14.4545C18.5315 14.2586 18.5917 14.069 18.6868 13.8964C18.7819 13.7238 18.91 13.5717 19.0639 13.4486C19.2178 13.3256 19.3945 13.2341 19.5838 13.1793C19.773 13.1245 19.9713 13.1075 20.1671 13.1293C20.3629 13.1512 20.5526 13.2113 20.7251 13.3065C20.8977 13.4016 21.0499 13.5297 21.1729 13.6836L18.8289 15.5576ZM28.0009 24.6196L29.1729 23.6816C29.3857 23.9476 29.5016 24.278 29.5016 24.6186C29.5016 24.9592 29.3857 25.2897 29.1729 25.5556L28.0009 24.6196ZM21.1729 35.5576C21.0513 35.7156 20.8995 35.8477 20.7262 35.9463C20.5529 36.0449 20.3617 36.108 20.1638 36.1318C19.9659 36.1557 19.7652 36.1398 19.5735 36.0852C19.3818 36.0306 19.2029 35.9383 19.0472 35.8138C18.8916 35.6892 18.7623 35.5349 18.667 35.3598C18.5717 35.1848 18.5122 34.9924 18.492 34.7941C18.4719 34.5958 18.4915 34.3954 18.5497 34.2048C18.6079 34.0141 18.7035 33.8369 18.8309 33.6836L21.1729 35.5576ZM21.1729 13.6836L29.1729 23.6816L26.8309 25.5576L18.8309 15.5576L21.1729 13.6836ZM29.1729 25.5556L21.1729 35.5576L18.8289 33.6836L26.8289 23.6836L29.1729 25.5556Z" fill="#007EA8"/>
                    </svg>
                </div>
            </div>
        </section> 
    </div>  
<?php
} else {
    //Para obtener 5 testimoniales aleatorios
    $args_random = array(
        'post_type' => 'testimonial',
        'posts_per_page' => 5,
        'orderby' => 'rand' 
    );

    $query_random_testimoniales = new WP_Query( $args_random );

    if ( $query_random_testimoniales->have_posts() ) { ?>
        <div class="wp-block-cover alignfull is-light is-style-default"> 
            <span aria-hidden="true" class="wp-block-cover__background has-white-background-color has-background-dim"></span>
            <img width="1440" height="568" class="wp-block-cover__image-background wp-image-464" alt="Historias de CEU FP" src="/wp-content/uploads/backgorund-testimonial.png" data-object-fit="cover" srcset="/wp-content/uploads/backgorund-testimonial.png 1440w, /wp-content/uploads/backgorund-testimonial-768x303.png 768w" sizes="auto, (max-width: 1440px) 100vw, 1440px">
            <aside class="wp-block-cover__inner-container is-layout-constrained wp-block-cover-is-layout-constrained">
                <div class="wp-block-columns is-layout-flex wp-container-core-columns-is-layout-11 wp-block-columns-is-layout-flex">
                    <div class="wp-block-column is-layout-flow wp-block-column-is-layout-flow">
                        <h2 class="wp-block-heading has-text-align-center fz-h3 has-black-color has-text-color has-link-color wp-elements-480448cf2fea05481e04d1bef77587e8" style="font-size:36px"><?php echo __('Historias de CEU FP', 'CEUFP'); ?></h2>
                    </div>
                </div>
                <div class="swiper swiper-testimonial swiper-initialized swiper-horizontal swiper-backface-hidden">
                    <div class="swiper-wrapper">
                        <?php 
                        while ( $query_random_testimoniales->have_posts() ) {
                            $query_random_testimoniales->the_post();
                        ?>
                            <div class="swiper-slide">
                                
                                <?= render_testimonial($testimonial); ?>
                            
                            </div>
                        <?php } ?>
                    </div>

                    <!-- Paginación -->
                    <div class="swiper-testimonial__pagination swiper-pagination-clickable swiper-pagination-bullets swiper-pagination-horizontal"></div>

                    <!-- Botones de navegación -->
                    <div class="swiper-testimonial__button-prev" tabindex="0" role="button" aria-label="Previous slide" aria-controls="swiper-wrapper-e4b4ab3567b75234" aria-disabled="false">
                        <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="48" height="48" rx="4" fill="#D1E6E8"></rect><rect x="48" y="48" width="48" height="48" rx="4" transform="rotate(-180 48 48)" fill="#D1E6E8"></rect><path d="M29.172 33.062C29.295 33.2159 29.3866 33.3925 29.4413 33.5818C29.4961 33.7711 29.5131 33.9693 29.4913 34.1652C29.4694 34.361 29.4093 34.5506 29.3142 34.7232C29.2191 34.8958 29.0909 35.0479 28.937 35.171C28.7831 35.294 28.6064 35.3856 28.4172 35.4404C28.2279 35.4951 28.0296 35.5121 27.8338 35.4903C27.638 35.4685 27.4483 35.4083 27.2758 35.3132C27.1032 35.2181 26.951 35.0899 26.828 34.936L29.172 33.062ZM20 24L18.828 24.938C18.6152 24.672 18.4993 24.3416 18.4993 24.001C18.4993 23.6604 18.6152 23.33 18.828 23.064L20 24ZM26.828 13.062C26.9496 12.904 27.1015 12.7719 27.2747 12.6733C27.448 12.5747 27.6392 12.5117 27.8371 12.4878C28.035 12.464 28.2357 12.4798 28.4274 12.5344C28.6191 12.589 28.7981 12.6813 28.9537 12.8058C29.1094 12.9304 29.2386 13.0847 29.3339 13.2598C29.4293 13.4349 29.4887 13.6272 29.5089 13.8255C29.529 14.0239 29.5094 14.2242 29.4512 14.4149C29.393 14.6055 29.2974 14.7827 29.17 14.936L26.828 13.062ZM26.828 34.936L18.828 24.938L21.17 23.062L29.17 33.062L26.828 34.936ZM18.828 23.064L26.828 13.062L29.172 14.936L21.172 24.936L18.828 23.064Z" fill="#007EA8"></path></svg>
                    </div>
                    <div class="swiper-testimonial__button-next">
                        <svg width="48" height="49" viewBox="0 0 48 49" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect y="0.619629" width="48" height="48" rx="4" fill="#D1E6E8"/>
                        <path d="M18.8289 15.5576C18.7059 15.4037 18.6144 15.2271 18.5596 15.0378C18.5048 14.8485 18.4878 14.6503 18.5096 14.4545C18.5315 14.2586 18.5917 14.069 18.6868 13.8964C18.7819 13.7238 18.91 13.5717 19.0639 13.4486C19.2178 13.3256 19.3945 13.2341 19.5838 13.1793C19.773 13.1245 19.9713 13.1075 20.1671 13.1293C20.3629 13.1512 20.5526 13.2113 20.7251 13.3065C20.8977 13.4016 21.0499 13.5297 21.1729 13.6836L18.8289 15.5576ZM28.0009 24.6196L29.1729 23.6816C29.3857 23.9476 29.5016 24.278 29.5016 24.6186C29.5016 24.9592 29.3857 25.2897 29.1729 25.5556L28.0009 24.6196ZM21.1729 35.5576C21.0513 35.7156 20.8995 35.8477 20.7262 35.9463C20.5529 36.0449 20.3617 36.108 20.1638 36.1318C19.9659 36.1557 19.7652 36.1398 19.5735 36.0852C19.3818 36.0306 19.2029 35.9383 19.0472 35.8138C18.8916 35.6892 18.7623 35.5349 18.667 35.3598C18.5717 35.1848 18.5122 34.9924 18.492 34.7941C18.4719 34.5958 18.4915 34.3954 18.5497 34.2048C18.6079 34.0141 18.7035 33.8369 18.8309 33.6836L21.1729 35.5576ZM21.1729 13.6836L29.1729 23.6816L26.8309 25.5576L18.8309 15.5576L21.1729 13.6836ZM29.1729 25.5556L21.1729 35.5576L18.8289 33.6836L26.8289 23.6836L29.1729 25.5556Z" fill="#007EA8"/>
                        </svg>
                    </div>
                </div>
            </aside>
        </div>  <?php
    } 
}

wp_reset_postdata();
?>
