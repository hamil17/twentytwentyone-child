<?php
    /**
     * Content Data Block template.
     *
     * @param array $block The block settings and attributes.
     */

    // Create class attribute allowing for custom "className" and "align" values.
    $class_name = 'content-data' . (!empty($block['className']) ? ' ' . $block['className'] : '');
    // Support custom "anchor" values.
    $anchor = !empty($block['anchor']) ? 'id="' . esc_attr($block['anchor']) . '" ' : '';

    // Support custom "anchor" values.
    $anchor = '';
    if ( ! empty( $block['anchor'] ) ) {
        $anchor = 'id="' . esc_attr( $block['anchor'] ) . '" ';
    }

    // Create class attribute allowing for custom "className" and "align" values.
    $class_name = 'content-data';
    if ( ! empty( $block['className'] ) ) {
        $class_name .= ' ' . $block['className'];
    }

    // Load values and assign defaults.
    $titulo_content_data = !empty(get_field( 'titulo_content_data' )) ? get_field( 'titulo_content_data' ) : '';
    ?>
    <div class=" wp-block-columns alignwide bg-primary-8 <?php echo esc_attr( $class_name ); ?>" <?php echo esc_attr( $anchor ); ?>>
        <div class="wp-block-column">
            <div class="content-data__container">
                <?php
                if( have_rows('content_data_items') ):
                    while ( have_rows('content_data_items') ) : the_row();
                        $icono_content_data = get_sub_field('icono_content_data');
                        $dato_content_data = get_sub_field('dato_content_data', false);
                        $texto_content_data = get_sub_field('texto_content_data', false);
                        ?>
                            <div class="content-data__item">
                                <img src="<?php echo esc_url($icono_content_data['url']); ?>" alt="" class="content-data__ico">
                                <p class="content-data__dato"><?php echo $dato_content_data; ?></p>
                                <p class="content-data__text"><?php echo $texto_content_data; ?></p>
                            </div>
                        <?php
                    endwhile;
                endif; ?> 
            </div> 
            <div class="wp-block-columns alignwide mt-xxl is-layout-flex wp-container-core-columns-is-layout-13 wp-block-columns-is-layout-flex">
                <div class="wp-block-column is-layout-flow wp-block-column-is-layout-flow">
                    <div class="wp-block-group gap-lg is-layout-grid wp-container-core-group-is-layout-12 wp-block-group-is-layout-grid grid-3">
                        <?php
                        if (have_rows('content_data_items')) :
                            while (have_rows('content_data_items')) : the_row();
                                $botones_content_data = get_sub_field('botones');
                                if ($botones_content_data) : 
                                    $icono_boton = $botones_content_data['icono']; 
                                    $contenido_boton = $botones_content_data['contenido']; 
    
                                    if (!empty($icono_boton['url']) && !empty($contenido_boton)) :
                                        if (strpos(strtolower($contenido_boton), 'cómo ser alumno') !== false) {
                                            $base_url = '/admision/como-ser-alumno/';
                                        } elseif (strpos(strtolower($contenido_boton), 'becas y ayudas') !== false) {
                                            $base_url = '/admision/becas-ayudas-seguros/';
                                        } elseif (strpos(strtolower($contenido_boton), 'dónde estamos') !== false) {
                                            $base_url = '/conocenos/donde-estamos/';
                                        }
    
                                        $url_actual = get_permalink(); 
    
                                        if (basename($url_actual) == 'fp-castellon') {
                                            if (strpos(strtolower($contenido_boton), 'dónde estamos') === false) {
                                                $ancla = 'fp-valencia';
                                            } else {
                                                $ancla = basename($url_actual);
                                            }
                                        } else {
                                            $ancla = basename($url_actual);
                                        }
                                        
                                        $enlace_boton = home_url($base_url) . '#' . $ancla;
                                        ?>
                                        <div class="wp-block-group box p-lg">
                                            <div class="wp-block-group__inner-container is-layout-constrained wp-block-group-is-layout-constrained">
                                                <div class="wp-block-image mb-ms">
                                                    <figure class="alignleft size-large">
                                                        <img src="<?php echo esc_url($icono_boton['url']); ?>" alt="" class="content-data__ico">
                                                    </figure>
                                                </div>
                                                <p class="fz-lg my-ms alignleft">
                                                    <strong> <?php
                                                        if(strpos(strtolower($contenido_boton), 'cómo ser alumno') !== false){ ?> 
                                                            <a href="<?php echo esc_url($enlace_boton); ?>"> 
                                                            <?php echo esc_html($contenido_boton); ?> 
                                                        </a>
                                                        <?php
                                                        }else{
                                                            ?> 
                                                            <a href="<?php echo esc_url(add_query_arg('active', $ancla, home_url($base_url))); ?>"> 
                                                                <?php echo esc_html($contenido_boton); ?> 
                                                            </a> <?php
                                                        } ?> 
                                                    </strong>
                                                </p>
                                            </div>
                                        </div> 
                                    <?php
                                    endif;
                                endif;
                            endwhile;
                        endif;
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>



