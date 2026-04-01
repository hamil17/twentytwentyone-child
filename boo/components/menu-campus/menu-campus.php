<?php 
$current_page_id = get_the_ID();

// Obtener las páginas hijas de la página actual que usen el template 'page-listado-familia.php'
$args = array(
    'post_type'      => 'page',
    'posts_per_page' => -1, 
    'post_parent'    => $current_page_id, 
    'meta_key'       => '_wp_page_template',
    'meta_value'     => 'page-listado-familia.php', 
    'orderby'        => 'title', 
    'order'          => 'ASC',
);
$query = new WP_Query($args);

if ($query->have_posts()) { ?>
    <div class="s-campus-asignaturas alignfull mt-xl">
        <div class="wp-block-columns alignwide">
            <div class="swiper swiper_estudios_asignatura">
                <div class="swipper-container swipper-container-estudios-asignatura">
                    <div class="swiper-wrapper ">
                        <?php 
                        // Mostrar cada página encontrada en un slide
                        while ($query->have_posts()) { 
                            $query->the_post();
    
                            $slug = get_post_field('post_name', get_the_ID()); 
                            // Buscar el término de la familia con el mismo nombre que el título del post
                            $familia_term = get_term_by('slug', $slug, 'familia');
    
                            if ($familia_term) {
                                // Obtener el icono de la familia desde la taxonomía
                                // $icono_familia = get_field('icono_familia', 'familia_' . $familia_term->term_id);
                                $icono_familia = get_field('icono_familia', $familia_term); //MEJOR ASÍ
                                $icono_url = $icono_familia;
                                $nombre_familia = $familia_term->name;
    
                                // Obtener el enlace de la página hija
                                $url = get_permalink();
                                ?>
                                <div class="swiper-slide <?php echo ($query->current_post === 0) ? 'first-slide' : ''; ?> <?php echo ($query->current_post === ($query->post_count - 1)) ? 'last-slide' : ''; ?>">
                                    <a href="<?= esc_url($url); ?>">
                                        <img src="<?= esc_url($icono_url); ?>" width="32" height="32" alt="<?= esc_attr($familia_term->name); ?>">
                                        <p><?= esc_html($nombre_familia); ?></p>
                                    </a>
                                </div>
                            <?php } 
                        } ?>
                    </div>
                </div>
                <div class="swiper-button-prev swiper-button-prev-estudios-asignatura" tabindex="0" role="button" aria-label="Previous slide" aria-controls="swiper-wrapper-85ef3910b88542b43" aria-disabled="false">
                    <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="48" y="48" width="48" height="48" rx="4" transform="rotate(-180 48 48)" fill="#007EA8"/><path d="M29.172 33.062C29.295 33.2159 29.3866 33.3925 29.4413 33.5818C29.4961 33.7711 29.5131 33.9693 29.4913 34.1652C29.4694 34.361 29.4093 34.5506 29.3142 34.7232C29.2191 34.8958 29.0909 35.0479 28.937 35.171C28.7831 35.294 28.6064 35.3856 28.4172 35.4404C28.2279 35.4951 28.0296 35.5121 27.8338 35.4903C27.638 35.4685 27.4483 35.4083 27.2758 35.3132C27.1032 35.2181 26.951 35.0899 26.828 34.936L29.172 33.062ZM20 24L18.828 24.938C18.6152 24.672 18.4993 24.3416 18.4993 24.001C18.4993 23.6604 18.6152 23.33 18.828 23.064L20 24ZM26.828 13.062C26.9496 12.904 27.1015 12.7719 27.2747 12.6733C27.448 12.5747 27.6392 12.5117 27.8371 12.4878C28.035 12.464 28.2357 12.4798 28.4274 12.5344C28.6191 12.589 28.7981 12.6813 28.9537 12.8058C29.1094 12.9304 29.2386 13.0847 29.3339 13.2598C29.4293 13.4349 29.4887 13.6272 29.5089 13.8255C29.529 14.0239 29.5094 14.2242 29.4512 14.4149C29.393 14.6055 29.2974 14.7827 29.17 14.936L26.828 13.062ZM26.828 34.936L18.828 24.938L21.17 23.062L29.17 33.062L26.828 34.936ZM18.828 23.064L26.828 13.062L29.172 14.936L21.172 24.936L18.828 23.064Z" fill="#D1E6E8"/></svg>
                </div>
                <div class="swiper-button-next swiper-button-next-estudios-asignatura" tabindex="-1" role="button" aria-label="Next slide" aria-controls="swiper-wrapper-85ef3910b88542b43" aria-disabled="true">
                    <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="48" height="48" rx="4" fill="#007EA8"/><path d="M18.828 14.938C18.7049 14.7841 18.6134 14.6075 18.5586 14.4182C18.5038 14.2289 18.4868 14.0307 18.5087 13.8348C18.5305 13.639 18.5907 13.4494 18.6858 13.2768C18.7809 13.1042 18.909 12.9521 19.063 12.829C19.2169 12.706 19.3935 12.6144 19.5828 12.5596C19.7721 12.5049 19.9703 12.4879 20.1661 12.5097C20.362 12.5315 20.5516 12.5917 20.7242 12.6868C20.8968 12.7819 21.0489 12.9101 21.172 13.064L18.828 14.938ZM28 24L29.172 23.062C29.3847 23.328 29.5006 23.6584 29.5006 23.999C29.5006 24.3396 29.3847 24.67 29.172 24.936L28 24ZM21.172 34.938C21.0503 35.096 20.8985 35.2281 20.7252 35.3267C20.5519 35.4253 20.3608 35.4883 20.1629 35.5122C19.9649 35.536 19.7643 35.5202 19.5725 35.4656C19.3808 35.411 19.2019 35.3187 19.0462 35.1942C18.8906 35.0696 18.7613 34.9153 18.666 34.7402C18.5707 34.5651 18.5112 34.3728 18.4911 34.1745C18.4709 33.9761 18.4905 33.7758 18.5487 33.5851C18.6069 33.3945 18.7025 33.2173 18.83 33.064L21.172 34.938ZM21.172 13.064L29.172 23.062L26.83 24.938L18.83 14.938L21.172 13.064ZM29.172 24.936L21.172 34.938L18.828 33.064L26.828 23.064L29.172 24.936Z" fill="#D1E6E8"/></svg>
                </div>
            </div> 
        </div>
    </div>
<?php }

// Reset post data
wp_reset_postdata();
?>
