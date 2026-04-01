<?php

$curso_actual_id = get_the_ID();

$campus = get_the_terms($curso_actual_id, 'campus_tax');
$tipos_de_estudio = get_the_terms($curso_actual_id, 'tipo');

// Obtener los slugs de los términos
$campus_actual_slug = ($campus) ? $campus[0]->slug : null;
$tipo_estudio_slug = ($tipos_de_estudio) ? $tipos_de_estudio[0]->slug : null;
$familia_profesional_slug = ($familia_profesional) ? $familia_profesional[0]->slug : null;

// Primer if: Buscar cursos que coincidan con campus, tipo de estudio y familia
$args = array(
    'posts_per_page' => 6, 
    'post__not_in' => array($curso_actual_id), // Excluir el curso actual
    'tax_query' => array(
        'relation' => 'AND',
        array(
            'taxonomy' => 'campus_tax',
            'field'    => 'slug',
            'terms'    => $campus_actual_slug, // Buscar cursos con el mismo campus
            'operator' => 'IN',
        ),
        array(
            'taxonomy' => 'tipo',
            'field'    => 'slug',
            'terms'    => $tipo_estudio_slug,  // Buscar cursos con el mismo tipo de estudio
            'operator' => 'IN',
        ),
        array(
            'taxonomy' => 'familia',
            'field'    => 'slug',
            'terms'    => $familia_profesional_slug,  // Buscar cursos con la misma familia profesional
            'operator' => 'IN',
        ),
    ),
);

$query_cursos_relacionados = new WP_Query($args);

if ($query_cursos_relacionados->have_posts()) {
    $cursos = $query_cursos_relacionados->posts;
    if (($cursos)) {  ?>
        <div class="grados-relacionados wp-block-columns alignfull py-xxxl bg-white is-layout-flex wp-container-core-columns-is-layout-3 wp-block-columns-is-layout-flex">
            <div class="wp-block-column is-layout-flow wp-block-column-is-layout-flow">
                <div class="wp-block-columns alignwide is-layout-flex wp-container-core-columns-is-layout-1 wp-block-columns-is-layout-flex">
                    <div class="wp-block-column is-layout-flow wp-block-column-is-layout-flow">
                        <h3 class="wp-block-heading with-arrow fz-h3"><?php echo __('Estudios Relacionados', 'CEUFP');?></h3>
                    </div>   
                </div>
                <div class="wp-block-columns alignwide mb-lg is-layout-flex wp-container-core-columns-is-layout-2 wp-block-columns-is-layout-flex">
                    <div class="wp-block-column is-layout-flow wp-block-column-is-layout-flow">
                        <div class="s-sliders-estudios">
                            <?php echo render_estudiosSlider_relacionados($cursos);?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php
    } 
} elseif ($campus_actual_slug && $tipo_estudio_slug) {
    // Si no hay cursos por campus, tipo de estudio y familia, buscar solo por campus y tipo de estudio
    $args = array(
        'posts_per_page' => 6,
        'post__not_in' => array($curso_actual_id),
        'tax_query' => array(
            'relation' => 'AND',
            array(
                'taxonomy' => 'campus_tax',
                'field'    => 'slug',
                'terms'    => $campus_actual_slug, // Buscar cursos con el mismo campus
                'operator' => 'IN',
            ),
            array(
                'taxonomy' => 'tipo',
                'field'    => 'slug',
                'terms'    => $tipo_estudio_slug,  // Buscar cursos con el mismo tipo de estudio
                'operator' => 'IN',
            ),
        ),
    );

    $query_cursos_relacionados = new WP_Query($args);
    if ($query_cursos_relacionados->have_posts()) {
        $cursos = $query_cursos_relacionados->posts; 
        if (($cursos)) {  ?>
            <div class="grados-relacionados wp-block-columns alignfull py-xxxl bg-white is-layout-flex wp-container-core-columns-is-layout-3 wp-block-columns-is-layout-flex">
                <div class="wp-block-column is-layout-flow wp-block-column-is-layout-flow">
                    <div class="wp-block-columns alignwide is-layout-flex wp-container-core-columns-is-layout-1 wp-block-columns-is-layout-flex">
                        <div class="wp-block-column is-layout-flow wp-block-column-is-layout-flow">
                            <h3 class="wp-block-heading with-arrow fz-h3"><?php echo __('Estudios Relacionados', 'CEUFP');?></h3>
                        </div>   
                    </div>
                    <div class="wp-block-columns alignwide mb-lg is-layout-flex wp-container-core-columns-is-layout-2 wp-block-columns-is-layout-flex">
                        <div class="wp-block-column is-layout-flow wp-block-column-is-layout-flow">
                            <div class="s-sliders-estudios">
                                <?php echo render_estudiosSlider_relacionados($cursos);?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php
        } 
    }else if ($campus_actual_slug) {
        // Si no hay cursos relacionados por campus, tipo de estudio y familia, ni campus y tipo, buscar solo por campus
        $args = array(
            'posts_per_page' => 6,
            'post__not_in' => array($curso_actual_id),
            'tax_query' => array(
                array(
                    'taxonomy' => 'campus_tax',
                    'field'    => 'slug',
                    'terms'    => $campus_actual_slug,
                    'operator' => 'IN',
                ),
            ),
        );
    
        $query_cursos_relacionados = new WP_Query($args);
        if ($query_cursos_relacionados->have_posts()) { 
            $cursos = $query_cursos_relacionados->posts; 
            if (($cursos)) {  ?>
                <div class="grados-relacionados wp-block-columns alignfull py-xxxl bg-white is-layout-flex wp-container-core-columns-is-layout-3 wp-block-columns-is-layout-flex">
                    <div class="wp-block-column is-layout-flow wp-block-column-is-layout-flow">
                        <div class="wp-block-columns alignwide is-layout-flex wp-container-core-columns-is-layout-1 wp-block-columns-is-layout-flex">
                            <div class="wp-block-column is-layout-flow wp-block-column-is-layout-flow">
                                <h3 class="wp-block-heading with-arrow fz-h3"><?php echo __('Estudios Relacionados', 'CEUFP');?></h3>
                            </div>   
                        </div>
                        <div class="wp-block-columns alignwide mb-lg is-layout-flex wp-container-core-columns-is-layout-2 wp-block-columns-is-layout-flex">
                            <div class="wp-block-column is-layout-flow wp-block-column-is-layout-flow">
                                <div class="s-sliders-estudios">
                                    <?php echo render_estudiosSlider_relacionados($cursos);?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php
            } 
        }
    } 

} 

wp_reset_postdata();
?>
