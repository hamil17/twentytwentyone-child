<?php
/**
 * Mostrar las últimas noticias de la entrada 'pastoral-y-voluntariado'.
 *
 * @param array $block The block settings and attributes.
 */

$args_recent_posts = array(
    'post_type'      => 'post',
    'posts_per_page' => 6,
    'post_status'    => 'publish',
    'orderby'    => 'date',
    'order'    => 'DESC',

);
$query_recent_posts = new WP_Query($args_recent_posts);
                                                             
if ($query_recent_posts->have_posts()) :?>
    <div class="ultimas-noticias wp-block-columns alignfull pb-xxxl is-layout-flex wp-container-core-columns-is-layout-3 wp-block-columns-is-layout-flex">
        <div class="wp-block-column is-layout-flow wp-block-column-is-layout-flow">
            <div class="wp-block-columns alignwide mb-lg is-layout-flex wp-container-core-columns-is-layout-2 wp-block-columns-is-layout-flex">
                <div class="wp-block-column is-layout-flow wp-block-column-is-layout-flow">
                    <div class="s-sliders-ultimas">
                        <div class="swiper swiper-ultimas_noticias swiper-initialized swiper-horizontal swiper-backface-hidden flechas-visibles">
                            <div class="swiper-container swiper-container-ultimas_noticias slider-ultimas __inner contenedor-ultimas-noticias">
                                <div class="swiper-wrapper"> 
                                    <?php
                                    while ($query_recent_posts->have_posts()) : $query_recent_posts->the_post();

                                        $img = get_the_post_thumbnail_url(get_the_ID(), 'medium');
                                        $link = get_permalink();
                                        $link_text = get_field('link_text', get_the_ID()) ?: 'Ver noticia';
                                        $categories = get_the_terms(get_the_ID(), 'category');
                                        $date = get_the_date('d M Y');
                                        $title = get_the_title();
                                        $place = get_field('place', get_the_ID());
                                        $hour = get_field('hour', get_the_ID()); ?>

                                        <div class="ultimas-noticias-item swiper-slide __slide"> <?php
                                            echo render_card_post($img, $link, $link_text, $categories, $date, $title, $place, $hour);  ?>
                                        </div> <?php
                                    endwhile;
                                    wp_reset_postdata(); ?>
                                </div>
                                <div class="mt-lg swiper-ultimas__pagination swiper-ultimas__pagination-ultimas_noticias"></div>
                            </div>
                            <div class="swiper-button-prev swiper-button-prev-ultimas_noticias swiper-button-prev-ultimas swiper-ultimas__button-prev">
                                <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect width="48" height="48" rx="4" fill="#D1E6E8"></rect>
                                    <rect x="48" y="48" width="48" height="48" rx="4" transform="rotate(-180 48 48)" fill="#D1E6E8"></rect>
                                    <path d="M29.172 33.062C29.295 33.2159 29.3866 33.3925 29.4413 33.5818C29.4961 33.7711 29.5131 33.9693 29.4913 34.1652C29.4694 34.361 29.4093 34.5506 29.3142 34.7232C29.2191 34.8958 29.0909 35.0479 28.937 35.171C28.7831 35.294 28.6064 35.3856 28.4172 35.4404C28.2279 35.4951 28.0296 35.5121 27.8338 35.4903C27.638 35.4685 27.4483 35.4083 27.2758 35.3132C27.1032 35.2181 26.951 35.0899 26.828 34.936L29.172 33.062ZM20 24L18.828 24.938C18.6152 24.672 18.4993 24.3416 18.4993 24.001C18.4993 23.6604 18.6152 23.33 18.828 23.064L20 24ZM26.828 13.062C26.9496 12.904 27.1015 12.7719 27.2747 12.6733C27.448 12.5747 27.6392 12.5117 27.8371 12.4878C28.035 12.464 28.2357 12.4798 28.4274 12.5344C28.6191 12.589 28.7981 12.6813 28.9537 12.8058C29.1094 12.9304 29.2386 13.0847 29.3339 13.2598C29.4293 13.4349 29.4887 13.6272 29.5089 13.8255C29.529 14.0239 29.5094 14.2242 29.4512 14.4149C29.393 14.6055 29.2974 14.7827 29.17 14.936L26.828 13.062ZM26.828 34.936L18.828 24.938L21.17 23.062L29.17 33.062L26.828 34.936ZM18.828 23.064L26.828 13.062L29.172 14.936L21.172 24.936L18.828 23.064Z" fill="#007EA8"></path>
                                </svg>
                            </div>
                            <div class="swiper-button-next swiper-button-next-ultimas_noticias swiper-button-next-ultimas swiper-ultimas__button-next">
                                <svg width="48" height="49" viewBox="0 0 48 49" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect y="0.0678711" width="48" height="48" rx="4" fill="#D1E6E8"></rect>
                                    <path d="M18.828 15.0059C18.7049 14.852 18.6134 14.6753 18.5586 14.486C18.5038 14.2968 18.4868 14.0985 18.5087 13.9027C18.5305 13.7069 18.5907 13.5172 18.6858 13.3447C18.7809 13.1721 18.909 13.0199 19.063 12.8969C19.2169 12.7738 19.3935 12.6823 19.5828 12.6275C19.7721 12.5727 19.9703 12.5558 20.1661 12.5776C20.362 12.5994 20.5516 12.6596 20.7242 12.7547C20.8968 12.8498 21.0489 12.978 21.172 13.1319L18.828 15.0059ZM28 24.0679L29.172 23.1299C29.3847 23.3958 29.5006 23.7263 29.5006 24.0669C29.5006 24.4075 29.3847 24.7379 29.172 25.0039L28 24.0679ZM21.172 35.0059C21.0503 35.1638 20.8985 35.296 20.7252 35.3946C20.5519 35.4931 20.3608 35.5562 20.1629 35.5801C19.9649 35.6039 19.7643 35.5881 19.5725 35.5335C19.3808 35.4789 19.2019 35.3866 19.0462 35.262C18.8906 35.1375 18.7613 34.9832 18.666 34.8081C18.5707 34.633 18.5112 34.4407 18.4911 34.2423C18.4709 34.044 18.4905 33.8437 18.5487 33.653C18.6069 33.4623 18.7025 33.2852 18.83 33.1319L21.172 35.0059ZM21.172 13.1319L29.172 23.1299L26.83 25.0059L18.83 15.0059L21.172 13.1319ZM29.172 25.0039L21.172 35.0059L18.828 33.1319L26.828 23.1319L29.172 25.0039Z" fill="#007EA8"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>  
            </div>
        </div>
    </div>
<?php
endif;
?>