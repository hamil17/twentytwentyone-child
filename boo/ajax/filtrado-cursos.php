<?php
function filtrar_cursos(){
    /**
     * Función para filtrar cursos basada en diferentes parámetros de entrada en un buscador de cursos.
     * Esta función maneja la búsqueda y filtrado en una interfaz como la mostrada en la imagen proporcionada.
     * 
     * @var string $nonce_check Verifica el nonce para seguridad en solicitudes AJAX, evitando CSRF.
     * @var string $keyword Palabra clave ingresada por el usuario para la búsqueda, se limpia y se convierte a slug.
     * @var string $keyword_slug Versión en formato slug de la palabra clave para facilitar búsquedas consistentes en taxonomías.
     * @var string $contenido_activo Tipo de contenido activo seleccionado por el usuario (ej. 'titulaciones' o 'otros').
     * @var array $titulaciones, $areas, $campuses, $modalidades Arrays de términos para filtrar por taxonomías específicas, basadas en la selección del usuario.
     * @var int $paged Número de la página actual para la paginación de resultados.
     * @var array $args Argumentos configurados para la consulta WP_Query que define los criterios de búsqueda.
     * @var WP_Query $query_filtros Objeto de consulta para obtener y manejar los posts filtrados de acuerdo a los parámetros.
     */
    
    // Verificar el nonce enviado en la petición AJAX para asegurar la seguridad de la solicitud
    $nonce_check = check_ajax_referer('nonce-filtros', 'nonce_filtros', false);

    // Obtener la palabra clave desde el POST y sanitizarla para evitar inyecciones de código
    $keyword = isset($_POST['keyword']) ? sanitize_text_field($_POST['keyword']) : '';

    // Convertir la palabra clave a formato slug para su uso en búsquedas taxonómicas
    if (!empty($keyword)) {
        $keyword_slug = strtolower($keyword);
        $keyword_slug = iconv('UTF-8', 'ASCII//TRANSLIT', $keyword_slug);
        $keyword_slug = preg_replace('/[^a-z0-9\s-]/', '', $keyword_slug);
        $keyword_slug = preg_replace('/\s+/', '-', $keyword_slug);
        $keyword_slug = preg_replace('/-+/', '-', $keyword_slug);
        $keyword_slug = trim($keyword_slug, '-');
    } else {
        $keyword_slug = '';
    }

    // Sanitizar y obtener valores adicionales de POST
    $contenido_activo = isset($_POST['contenido_activo']) ? sanitize_text_field($_POST['contenido_activo']) : '';
    $titulaciones = isset($_POST['datos_titulaciones']) ? array_map('sanitize_text_field', $_POST['datos_titulaciones']) : array();
    $areas        = isset($_POST['datos_areas']) ? array_map('sanitize_text_field', $_POST['datos_areas']) : array();
    $campuses     = isset($_POST['datos_campuses']) ? array_map('sanitize_text_field', $_POST['datos_campuses']) : array();
    $modalidades  = isset($_POST['datos_modalidades']) ? array_map('sanitize_text_field', $_POST['datos_modalidades']) : array();

    // Determinar la página actual para la paginación
    $paged = isset($_POST['pagina']) ? intval($_POST['pagina']) : (get_query_var('paged') ? get_query_var('paged') : (get_query_var('page') ? get_query_var('page') : 1));

    // Configurar los argumentos para la consulta WP_Query
    $args = array(
        's'              => $keyword,
        'paged'          => $paged,
        'posts_per_page' => 16,
        'post_status'    => 'publish',
        'meta_key'       => 'orden',
        'orderby'        => array(
            'meta_value_num' => 'ASC',
            'title'          => 'ASC',
        ),
    );
    
    // Configurar los tipos de post y meta_query basados en el contenido activo
    if ($contenido_activo == 'todos') {
        $args['post_type'] = array('page', 'post');
    } elseif ($contenido_activo == 'titulaciones') {
        $args['post_type'] = 'page';
        $args['meta_query'] = array(
            array(
                'key'     => '_wp_page_template',
                'value'   => array('page-curso-general.php', 'page-curso-campus.php', 'page-listado-cursos.php'),
                'compare' => 'IN',
            ),
        );
    } elseif ($contenido_activo == 'otros') {
        $args['post_type'] = array('page', 'post');
        $args['meta_query'] = array(
            'relation' => 'OR',
            array(
                'key'     => '_wp_page_template',
                'value'   => array('page-curso-general.php', 'page-curso-campus.php', 'page-listado-cursos.php'),
                'compare' => 'NOT IN',
            ),
            array(
                'key'     => '_wp_page_template',
                'compare' => 'NOT EXISTS',
            ),
        );
    }

    // Configurar tax_query basado en términos de búsqueda y filtros seleccionados
    $tax_query = array('relation' => 'OR');
    $filter_terms = array_filter(array_merge($titulaciones, $areas, $modalidades, $campuses));
    $term = get_term_by('slug', $keyword_slug, 'busqueda');
    if ($term) {
        $filter_terms[] = $term->slug;
    }
    if (!empty($filter_terms)) {
        $tax_query[] = array(
            'taxonomy' => 'busqueda',
            'field'    => 'slug',
            'terms'    => $filter_terms,
            'operator' => 'AND',
        );
    }
    if (count($tax_query) > 1) {
        $args['tax_query'] = $tax_query;
    }

    // Ejecutar la consulta con los argumentos configurados y manejar la salida de los resultados
    $query_filtros = new WP_Query($args);
    if ($query_filtros->have_posts()) {
        $numero_resultados_filtrado = $query_filtros->found_posts;
        echo "<p class='numero-resultados-filtrado' style='display:none'>".$numero_resultados_filtrado."</p>";
        echo "<div class='resultados-inner'>";
        while ($query_filtros->have_posts()) {
            $query_filtros->the_post();
            global $post;
            echo render_resultado($post);
        }
        echo "</div>";
        echo "<div class='paginacion' id='".$paged."'>";
        echo paginacion_custom($query_filtros, $paged);
        echo "</div>";
    } else {
        echo "<p class='numero-resultados-filtrado' style='display:none'>0</p>";
        echo "<img class='sin-resultados' src='/wp-content/uploads/resultados.svg'>";
    }

    // Restablecer datos de la consulta y finalizar la ejecución de la acción
    wp_reset_postdata();
    wp_die();
}

// Registrar la función como un hook para acciones AJAX de WordPress
add_action('wp_ajax_nopriv_filtrar-cursos', 'filtrar_cursos');
add_action('wp_ajax_filtrar-cursos', 'filtrar_cursos');
