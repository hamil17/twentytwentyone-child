<?php

//CADA RESULTADO DE BÚSQUEDA
function render_resultado($post){
    setup_postdata($post);

    $permalink = get_the_permalink($post);
    $title = get_the_title($post);
    $template_slug = get_page_template_slug($post);

    $tipo_post = $post->post_type;
    
    ob_start();
    ?>

    <div class="resultado <?php echo $tipo_post; ?>">
        <a href="<?php echo $permalink; ?>">

            <div class="contenido">

                <?php if($tipo_post == 'post'){ ?>
                    <p class="fecha"><?php echo get_field('ceu_event_date'); ?></p>
                <?php } ?>
                    
                <h3><?php echo $title; ?></h3>

                <?php
                // if (has_excerpt($post)) {
                //     $extracto = get_the_excerpt($post);
                // } else {
                //     $extracto = wp_trim_words(get_the_content(null, false, $post), 30, '...');
                // }

                if (get_field('extracto_customizado',$post)) {
                    $extracto = get_field('extracto_customizado',$post);
                } else {
                    $extracto = wp_trim_words(get_the_content(null, false, $post), 30, '...');
                }

                // Verificar si hay contenido antes de imprimir
                if (!empty($extracto)) {
                    echo '<p class="extracto">' . esc_html($extracto) . '</p>';
                }
                ?>


                <?php if($tipo_post == 'page' && ($template_slug === 'page-curso-general.php' || $template_slug === 'page-curso-campus.php')){ ?>

                    <div class="fila-abajo">

                        <div class="tags-container">
                            <?php
                            
                            $tipos = get_the_terms($post->ID, 'tipo');

                            $campuses = get_terms(array(
                                'taxonomy'   => 'campus_tax',
                                'object_ids' => $post->ID,
                                'exclude'    => array(145,192),
                            ));

                            $modalidades = get_terms(array(
                                'taxonomy'   => 'modalidad_tax',
                                'object_ids' => $post->ID,
                            ));

                            if (!empty($tipos) && !is_wp_error($tipos)) {
                                $tipo = reset($tipos)->name;
                                echo '<p class="tag">' . esc_html($tipo) . '</p>';
                            }
                            if (!empty($campuses) && !is_wp_error($campuses)) {
                                foreach($campuses as $campus){
                                    echo '<p class="tag">' . esc_html($campus->name) . '</p>';
                                }
                            }
                            if (!empty($modalidades) && !is_wp_error($modalidades)) {
                                foreach ($modalidades as $modalidad) {
                                    echo '<p class="tag">' . esc_html($modalidad->name) . '</p>';
                                }
                            }
                            
                            ?>
                        </div>

                    </div>
                <?php } ?>
                
            </div>

        </a>
    </div>

    <?php
    $output = ob_get_clean();
    wp_reset_postdata();
    return $output;
}