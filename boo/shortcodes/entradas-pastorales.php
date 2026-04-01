<?php

function shortcode_entradas_pastorales() {

    $args = array(
        'posts_per_page' => -1,
        'cat' => 83,
    );

    $query = new WP_Query($args);

    if ($query->have_posts()) {
        $output = '';

        $categories = array(
            '81' => 'Madrid',
            '291' => 'Sevilla',
            '295' => 'Castellón',
            '292' => 'Valencia',
        );

        $output .= '<div class="wp-block-columns alignwide pt-lg pb-ms is-layout-flex wp-container-core-columns-is-layout-6 wp-block-columns-is-layout-flex mb-xxxl">';
            $output .= '<div class="wp-block-column is-layout-flow wp-block-column-is-layout-flow">';

                $output .= '<div class="s-submenu tabs-entradas-pastoral">';
                    $output .= '<ul class="__items menu-tabs mb-xl">';
                
                        $output .= '<li id="" class="item active"><span>Todas (' . esc_html($query->found_posts) . ')</span></li>';
                
                        foreach ($categories as $id => $name) {
                            
                            $args_tabs = array(
                                'posts_per_page' => -1,
                                'tax_query' => array(
                                    array(
                                        'taxonomy' => 'category',
                                        'field'    => 'term_id',
                                        'terms'    => array(83, $id),
                                        'operator' => 'AND', // Solo cuenta entradas que tienen ambas categorías
                                    ),
                                ),
                            );

                            $query_tabs = new WP_Query($args_tabs);

                            if ($query_tabs->have_posts()) {

                                $entry_count = $query_tabs->found_posts;
                                $output .= '<li id="' . esc_attr($id) . '" class="item"><span>' . esc_html($name) . ' (' . esc_html($entry_count) . ')</span></li>';

                                wp_reset_postdata();

                            }
                            
                        }
                
                    $output .= '</ul>';
                $output .= '</div>';
            
                $output .= '<div class="swiper entradas-pastoral">';
                    $output .= '<div class="swiper-container swiper-container-entradas-pastoral">';
                        $output .= '<div class="swiper-wrapper">';

                            while ($query->have_posts()) {
                                $query->the_post();

                                $featured_image = get_the_post_thumbnail_url(get_the_ID(), 'full');

                                $output .= '<div class="entradas-pastoral-item swiper-slide" data-category="todas">';
                                    $output .= '<div class="card">';
                                        $output .= '<div class="card__container">';
                                            $output .= '<figure class="card__img">';
                                                $output .= '<img decoding="async" src="' . esc_url($featured_image) . '" alt="' . esc_attr(get_the_title()) . '">';
                                            $output .= '</figure>';
                                            $output .= '<div class="card__content">';
                                                $output .= '<p class="card__title">' . esc_html(get_the_title()) . '</p>';
                                                $output .= '<div class="card__link">';
                                                    $output .= '<a href="' . esc_url(get_the_permalink()) . '">';
                                                        $output .= '<span>Más información</span>';
                                                        $output .= '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="25" viewBox="0 0 24 25" fill="none">';
                                                            $output .= '<path d="M14.53 16.7792C14.3878 16.9117 14.1998 16.9838 14.0055 16.9804C13.8112 16.9769 13.6258 16.8982 13.4884 16.7608C13.351 16.6234 13.2723 16.438 13.2688 16.2437C13.2654 16.0494 13.3375 15.8614 13.47 15.7192L14.53 16.7792ZM18 12.2492L18.53 11.7192C18.5997 11.7888 18.655 11.8715 18.6927 11.9626C18.7304 12.0536 18.7498 12.1511 18.7498 12.2497C18.7498 12.3482 18.7304 12.4458 18.6927 12.5368C18.655 12.6278 18.5997 12.7105 18.53 12.7802L18 12.2492ZM13.47 8.77918C13.3963 8.71052 13.3372 8.62771 13.2962 8.53572C13.2552 8.44372 13.2332 8.3444 13.2314 8.2437C13.2296 8.143 13.2482 8.04297 13.2859 7.94958C13.3236 7.85619 13.3797 7.77136 13.451 7.70014C13.5222 7.62892 13.607 7.57277 13.7004 7.53505C13.7938 7.49733 13.8938 7.47881 13.9945 7.48059C14.0952 7.48236 14.1945 7.5044 14.2865 7.5454C14.3785 7.58639 14.4613 7.64549 14.53 7.71918L13.47 8.77918ZM6 12.9992C5.80109 12.9992 5.61032 12.9202 5.46967 12.7795C5.32902 12.6389 5.25 12.4481 5.25 12.2492C5.25 12.0503 5.32902 11.8595 5.46967 11.7188C5.61032 11.5782 5.80109 11.4992 6 11.4992V12.9992ZM13.47 15.7192L17.47 11.7192L18.53 12.7802L14.53 16.7792L13.47 15.7192ZM17.47 12.7802L13.47 8.78018L14.53 7.71918L18.53 11.7192L17.47 12.7802ZM18 12.9992H6V11.4992H18V12.9992Z" fill="#007EA8"></path>';
                                                        $output .= '</svg>';
                                                    $output .= '</a>';
                                                $output .= '</div>';
                                            $output .= '</div>';
                                        $output .= '</div>';
                                    $output .= '</div>';
                                $output .= '</div>';

                            }

                        $output .= '</div>';
                    $output .= '</div>';
                    $output .= '<div class="swiper-pagination-bullets swiper-entradas-pastoral__pagination"></div>';
                    $output .= '<div class="swiper-button-prev swiper-button-prev-entradas-pastoral">
                        <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="48" height="48" rx="4" fill="#D1E6E8"></rect><rect x="48" y="48" width="48" height="48" rx="4" transform="rotate(-180 48 48)" fill="#D1E6E8"></rect><path d="M29.172 33.062C29.295 33.2159 29.3866 33.3925 29.4413 33.5818C29.4961 33.7711 29.5131 33.9693 29.4913 34.1652C29.4694 34.361 29.4093 34.5506 29.3142 34.7232C29.2191 34.8958 29.0909 35.0479 28.937 35.171C28.7831 35.294 28.6064 35.3856 28.4172 35.4404C28.2279 35.4951 28.0296 35.5121 27.8338 35.4903C27.638 35.4685 27.4483 35.4083 27.2758 35.3132C27.1032 35.2181 26.951 35.0899 26.828 34.936L29.172 33.062ZM20 24L18.828 24.938C18.6152 24.672 18.4993 24.3416 18.4993 24.001C18.4993 23.6604 18.6152 23.33 18.828 23.064L20 24ZM26.828 13.062C26.9496 12.904 27.1015 12.7719 27.2747 12.6733C27.448 12.5747 27.6392 12.5117 27.8371 12.4878C28.035 12.464 28.2357 12.4798 28.4274 12.5344C28.6191 12.589 28.7981 12.6813 28.9537 12.8058C29.1094 12.9304 29.2386 13.0847 29.3339 13.2598C29.4293 13.4349 29.4887 13.6272 29.5089 13.8255C29.529 14.0239 29.5094 14.2242 29.4512 14.4149C29.393 14.6055 29.2974 14.7827 29.17 14.936L26.828 13.062ZM26.828 34.936L18.828 24.938L21.17 23.062L29.17 33.062L26.828 34.936ZM18.828 23.064L26.828 13.062L29.172 14.936L21.172 24.936L18.828 23.064Z" fill="#007EA8"></path></svg>
                    </div>';
                    $output .= '<div class="swiper-button-next swiper-button-next-entradas-pastoral">
                        <svg width="48" height="49" viewBox="0 0 48 49" fill="none" xmlns="http://www.w3.org/2000/svg"><rect y="0.0678711" width="48" height="48" rx="4" fill="#D1E6E8"></rect><path d="M18.828 15.0059C18.7049 14.852 18.6134 14.6753 18.5586 14.486C18.5038 14.2968 18.4868 14.0985 18.5087 13.9027C18.5305 13.7069 18.5907 13.5172 18.6858 13.3447C18.7809 13.1721 18.909 13.0199 19.063 12.8969C19.2169 12.7738 19.3935 12.6823 19.5828 12.6275C19.7721 12.5727 19.9703 12.5558 20.1661 12.5776C20.362 12.5994 20.5516 12.6596 20.7242 12.7547C20.8968 12.8498 21.0489 12.978 21.172 13.1319L18.828 15.0059ZM28 24.0679L29.172 23.1299C29.3847 23.3958 29.5006 23.7263 29.5006 24.0669C29.5006 24.4075 29.3847 24.7379 29.172 25.0039L28 24.0679ZM21.172 35.0059C21.0503 35.1638 20.8985 35.296 20.7252 35.3946C20.5519 35.4931 20.3608 35.5562 20.1629 35.5801C19.9649 35.6039 19.7643 35.5881 19.5725 35.5335C19.3808 35.4789 19.2019 35.3866 19.0462 35.262C18.8906 35.1375 18.7613 34.9832 18.666 34.8081C18.5707 34.633 18.5112 34.4407 18.4911 34.2423C18.4709 34.044 18.4905 33.8437 18.5487 33.653C18.6069 33.4623 18.7025 33.2852 18.83 33.1319L21.172 35.0059ZM21.172 13.1319L29.172 23.1299L26.83 25.0059L18.83 15.0059L21.172 13.1319ZM29.172 25.0039L21.172 35.0059L18.828 33.1319L26.828 23.1319L29.172 25.0039Z" fill="#007EA8"></path></svg>
                    </div>';
                $output .= '</div>';

            $output .= '</div>';
        $output .= '</div>';   

        wp_reset_postdata();

        return $output;
    } else {
        return '<p>No hay entradas disponibles en esta categoría.</p>';
    }
}

// Registrar el shortcode
add_shortcode('entradas-pastorales', 'shortcode_entradas_pastorales');