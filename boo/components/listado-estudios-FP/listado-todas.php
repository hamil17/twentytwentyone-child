<?php
/**
 * Listado de cursos ordenados por Tipos de Estudio
 *
 * @param string $tipo_fichas Cambiar entre fichas de FP CAMPUS y FP GENERAL.
 * @param array  $campus_index Valores Nombre de sección y slug taxonomía "campus" para generar array con los items de Campus seleccionados.
 * @param array  $campus_value Valores TRUE/FALSE para generar array con los items de Campus seleccionados.
 * @param array  $contenidos_tipo_index Valores Nombre de sección y slug taxonomía "tipo-estudio" para generar array con los items de Tipos de Estudio seleccionados.
 * @param array  $contenidos_tipo_value Valores TRUE/FALSE para generar array con los items de Tipos de Estudio seleccionados.
 * 
 */


$tipoEstudio = array();
 foreach ($contenidos_tipo_index as $index) {
    if($contenidos_tipo_value[$index['name']]){
        $tipoEstudio[$index['label']] = $index['name'];
    }
 }

foreach ($tipoEstudio as $index => $value) {
    $atributos = array();
    $nombreTipo = $index;
    $slugTipo = $value;

    $args = array(
        'post_type' => 'page',
        'posts_per_page' => -1,
        'has_password' => false,
        'meta_key' => '_wp_page_template',
        'orderby' => 'title',
        'order' => 'ASC'
    );

    //SLUG TIPO DE ESTUDIO
    if($slugTipo){
        $atributos[] = array(
            'taxonomy' => 'tipo',
            'operator' => 'IN',
            'field' => 'slug',
            'terms' => array($slugTipo)
        );
    }

    if($tipo_fichas === 'general'){
        //FP GENERAL
        $args['meta_value'] = 'page-curso-general.php';
    }elseif($tipo_fichas === 'campus'){
        //FP CAMPUS
        $args['meta_value'] = 'page-curso-campus.php';
        $slugsCampus = array();
        foreach ($campus_index as $index) {
            if($campus_value[$index['name']]){
                $slugsCampus = $index['name'];
            }
        }
        //SLUGS CAMPUS
        $atributos[] = array(
            'taxonomy' => 'campus_tax',
            'operator' => 'IN',
            'field' => 'slug',
            'terms' => array($slugsCampus)
        );
    }

    if ($atributos) {
        $args['tax_query'] = $atributos;
    }
    
    $query_estudios = new WP_Query($args);

    if($query_estudios->have_posts()){
        if($slugTipo == 'master-profesional') $slugTipo = 'master';
        ?>
            <div <?php echo esc_attr( $anchor ); ?>class="<?php echo esc_attr( $class_name ); ?>">
                <a href="../<?php echo $slugTipo ;?>/" class="nolink"><h2 class="wp-block-heading with-arrow fz-h3 mb-lg"><?php echo $nombreTipo; ?></h2></a>
                <div class="cards-grid">
                    <?php while ($query_estudios->have_posts()): $query_estudios->the_post(); ?>
                        <?php echo render_card_degrees(get_the_ID()); ?>
                    <?php endwhile; ?>
                </div>
            </div>
        <?php
        wp_reset_query();
        wp_reset_postdata();
    }
}



