<?php
// Hook para agregar el menú en el admin de WordPress
add_action('admin_menu', 'crear_pagina_admin_asignar_terminos');

function crear_pagina_admin_asignar_terminos() {
    add_menu_page(
        'Asignar Términos', // Título de la página
        'Asignar Términos', // Título del menú
        'manage_options',  // Capacidad requerida
        'asignar_terminos', // Slug de la página
        'mostrar_pagina_asignar_terminos', // Callback para mostrar contenido
        'dashicons-update', // Icono del menú
        20                  // Posición en el menú
    );
}

function mostrar_pagina_asignar_terminos() {
    // Comprueba qué botón fue presionado
    if (isset($_POST['ejecutar_asignacion_paginas'])) {
        asignar_terminos_a_busqueda();
        echo '<div class="updated"><p>Los términos de las páginas han sido asignados correctamente.</p></div>';
    }

    if (isset($_POST['ejecutar_asignacion_entradas'])) {
        asignar_etiquetas_a_busqueda();
        echo '<div class="updated"><p>Las etiquetas de las entradas han sido asignadas correctamente.</p></div>';
    }

    // Contenido de la página
    echo '<div class="wrap">
        <h1>Asignar Términos a la Taxonomía "busqueda"</h1>
        <br><br>
        <form method="post">
            <input type="hidden" name="ejecutar_asignacion_paginas" value="1">
            <button type="submit" class="button button-primary">Asignar Términos de Páginas</button>
        </form>
        <br><br>
        <form method="post">
            <input type="hidden" name="ejecutar_asignacion_entradas" value="1">
            <button type="submit" class="button button-primary">Asignar Etiquetas de Entradas</button>
        </form>
    </div>';
}

function asignar_terminos_a_busqueda() {
    // Argumentos para obtener páginas con los templates específicos
    $args = [
        'post_type'      => 'page',
        'posts_per_page' => -1,
        'meta_query'     => [
            [
                'key'     => '_wp_page_template',
                'value'   => ['page-curso-general.php', 'page-curso-campus.php'],
                'compare' => 'IN',
            ],
        ],
    ];

    // Consulta de páginas
    $query = new WP_Query($args);

    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();

            $page_id = get_the_ID();

            // Taxonomías de origen
            $taxonomias_origen = ['tipo', 'familia', 'modalidad_tax', 'campus_tax'];

            foreach ($taxonomias_origen as $taxonomia) {
                // Obtiene los términos de la taxonomía actual
                $terminos = wp_get_post_terms($page_id, $taxonomia);

                if (!empty($terminos) && !is_wp_error($terminos)) {
                    foreach ($terminos as $termino) {
                        // Comprueba si el término ya existe en "busqueda"
                        $termino_existente = term_exists($termino->slug, 'busqueda');

                        if (!$termino_existente) {
                            // Crea el término en la taxonomía "busqueda" si no existe
                            wp_insert_term($termino->name, 'busqueda', [
                                'slug' => $termino->slug,
                            ]);
                        }

                        // Asigna el término a la página actual
                        wp_set_post_terms($page_id, $termino->slug, 'busqueda', true);
                    }
                }
            }
        }
        wp_reset_postdata();
    }
}

function asignar_etiquetas_a_busqueda() {
    // Argumentos para obtener todas las entradas
    $args = [
        'post_type'      => 'post',
        'posts_per_page' => -1,
    ];

    // Consulta de entradas
    $query = new WP_Query($args);

    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();

            $post_id = get_the_ID();

            // Obtiene las etiquetas de la entrada
            $etiquetas = wp_get_post_tags($post_id);

            if (!empty($etiquetas) && !is_wp_error($etiquetas)) {
                foreach ($etiquetas as $etiqueta) {
                    // Comprueba si el término ya existe en "busqueda"
                    $termino_existente = term_exists($etiqueta->slug, 'busqueda');

                    if (!$termino_existente) {
                        // Crea el término en la taxonomía "busqueda" si no existe
                        wp_insert_term($etiqueta->name, 'busqueda', [
                            'slug' => $etiqueta->slug,
                        ]);
                    }

                    // Asigna el término a la entrada actual
                    wp_set_post_terms($post_id, $etiqueta->slug, 'busqueda', true);
                }
            }
        }
        wp_reset_postdata();
    }
}