<?php
/**
 * Content Data Block template for displaying campuses.
 *
 * @param array $block The block settings and attributes.
 */

// Support custom "anchor" values.
$anchor = '';
if ( ( $block['anchor'] ) ) {
    $anchor = 'id="' . esc_attr( $block['anchor'] ) . '" ';
}

// Create class attribute allowing for custom "className" and "align" values.
$class_name = 'campus-block';
if ( ( $block['className'] ) ) {
    $class_name .= ' ' . $block['className'];
}

// Para recuperar los IDs de los cursos asociados al curso general
$cursos_ids = get_field('localizacion_curso');

if ($cursos_ids) { ?>
    <div class="mt-xxl wp-block-columns alignwide <?php echo esc_attr($class_name); ?>" <?php echo esc_attr($anchor); ?>>
        <div class="wp-block-column">
            <div class="campus-block__container">
                <h2 class="wp-block-heading with-arrow fz-h3 mb-md"><?php echo __('¿Dónde puedes estudiar este curso?', 'CEUFP'); ?></h2>
                <div class="wp-block-columns alignwide is-layout-flex wp-container-core-columns-is-layout-11 wp-block-columns-is-layout-flex gap-lg p-none swiper swiper-donde-cursar">
                    <div class="swiper-container swiper-container-donde-cursar">
                        <div class="swiper-wrapper">
                            <?php // Para recorrer los IDs de los campus
                                foreach ($cursos_ids as $cursos_id) {
                                    // Para obtener el termino asociado al campus
                                    $campus_terms = get_the_terms($cursos_id, 'campus_tax');
                                    if ($campus_terms) {
                                        $cursos_term = $campus_terms[0]; // Para coger el primer termino asociado
    
                                        // Recupera la imagen del campus
                                        $imagen_campus = get_field('img_campus', 'campus_tax_' . $cursos_term->term_id);
    
                                        // la URL de la pagina del campus
                                        $curso_permalink = get_the_permalink($cursos_id);
                                        
                                        // Nombre del curso
                                        $nombre_curso = get_the_title();
    
                                        // nombre del campus
                                        $nombre_campus = esc_html($cursos_term->name);
                                        ?>
                                        
                                            <div class="swiper-slide">
                                                <div class="card">
                                                    <a href="<?php echo esc_url($curso_permalink); ?>" class="card__container">
                                                        <?php if ($imagen_campus) { ?>
                                                            <figure class="card__img">
                                                                <img src="<?php echo esc_url($imagen_campus); ?>" alt="<?php echo esc_attr($nombre_campus); ?>">
                                                            </figure>
                                                        <?php } ?>
                                                        <div class="card__content">
                                                            <h3 class="fz-h5"><?php echo $nombre_campus; ?></h3>
                                                            <div class="card__link">
                                                                <a href="<?php echo esc_url($curso_permalink); ?>">
                                                                    <span><?php echo __('Más información', 'CEUFP'); ?></span>
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="25" viewBox="0 0 24 25" fill="none">
                                                                        <path d="M14.53 16.7792C14.3878 16.9117 14.1998 16.9838 14.0055 16.9804C13.8112 16.9769 13.6258 16.8982 13.4884 16.7608C13.351 16.6234 13.2723 16.438 13.2688 16.2437C13.2654 16.0494 13.3375 15.8614 13.47 15.7192L14.53 16.7792ZM18 12.2492L18.53 11.7192C18.5997 11.7888 18.655 11.8715 18.6927 11.9626C18.7304 12.0536 18.7498 12.1511 18.7498 12.2497C18.7498 12.3482 18.7304 12.4458 18.6927 12.5368C18.655 12.6278 18.5997 12.7105 18.53 12.7802L18 12.2492ZM13.47 8.77918C13.3963 8.71052 13.3372 8.62771 13.2962 8.53572C13.2552 8.44372 13.2332 8.3444 13.2314 8.2437C13.2296 8.143 13.2482 8.04297 13.2859 7.94958C13.3236 7.85619 13.3797 7.77136 13.451 7.70014C13.5222 7.62892 13.607 7.57277 13.7004 7.53505C13.7938 7.49733 13.8938 7.47881 13.9945 7.48059C14.0952 7.48236 14.1945 7.5044 14.2865 7.5454C14.3785 7.58639 14.4613 7.64549 14.53 7.71918L13.47 8.77918ZM6 12.9992C5.80109 12.9992 5.61032 12.9202 5.46967 12.7795C5.32902 12.6389 5.25 12.4481 5.25 12.2492C5.25 12.0503 5.32902 11.8595 5.46967 11.7188C5.61032 11.5782 5.80109 11.4992 6 11.4992V12.9992ZM13.47 15.7192L17.47 11.7192L18.53 12.7802L14.53 16.7792L13.47 15.7192ZM17.47 12.7802L13.47 8.78018L14.53 7.71918L18.53 11.7192L17.47 12.7802ZM18 12.9992H6V11.4992H18V12.9992Z" fill="#007EA8"/>
                                                                    </svg>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>
    
                                        
                                    <?php
                                    }
                                } 
                            ?>
                        </div>
                    </div>
                    <div class="swiper-pagination swiper-pagination-donde-cursar"></div>
                </div>
            </div>
        </div>
    </div>
<?php 
}
?>