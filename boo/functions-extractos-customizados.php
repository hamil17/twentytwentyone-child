<?php

add_action('admin_menu', function () {
    $current_user = wp_get_current_user();

    if (is_user_logged_in() && $current_user->user_login === 'buleboo') {
        add_menu_page(
            'Gestión de Extractos',
            'Gestión de Extractos',
            'manage_options',
            'gestion-extractos',
            'render_gestion_extractos_page',
            'dashicons-admin-generic',
            4
        );
    }
});

function render_gestion_extractos_page()
{
    $step_post = isset($_GET['borrar_extractos_step_post']) ? intval($_GET['borrar_extractos_step_post']) : false;
    $step_page = isset($_GET['borrar_extractos_step_page']) ? intval($_GET['borrar_extractos_step_page']) : false;

    if (isset($_POST['copiar_extractos'])) {
        copiar_extractos_a_custom_field();
        echo '<div class="notice notice-success"><p>Extractos copiados al campo ACF "extracto_customizado".</p></div>';
    }

    if (isset($_POST['copiar_desde_custom'])) {
        copiar_desde_custom_field_a_extractos();
        echo '<div class="notice notice-success"><p>Extractos actualizados desde el campo ACF "extracto_customizado".</p></div>';
    }

    if ($step_post !== false) {
        $procesados = borrar_extractos_por_lotes($step_post, 100, 'post');
        if ($procesados > 0) {
            $next_step = $step_post + 1;
            echo '<div class="notice notice-info"><p>Procesando lote #' . esc_html($step_post) . ' de entradas... (' . $procesados . ' actualizadas)</p></div>';
            echo '<script>
                setTimeout(function() {
                    window.location.href = "' . admin_url('admin.php?page=gestion-extractos&debug=debug&borrar_extractos_step_post=' . $next_step) . '";
                }, 1000);
            </script>';
        } else {
            echo '<div class="notice notice-success"><p>Todos los extractos de entradas han sido borrados.</p></div>';
        }
    }

    if ($step_page !== false) {
        $procesados = borrar_extractos_por_lotes($step_page, 100, 'page');
        if ($procesados > 0) {
            $next_step = $step_page + 1;
            echo '<div class="notice notice-info"><p>Procesando lote #' . esc_html($step_page) . ' de páginas... (' . $procesados . ' actualizadas)</p></div>';
            echo '<script>
                setTimeout(function() {
                    window.location.href = "' . admin_url('admin.php?page=gestion-extractos&debug=debug&borrar_extractos_step_page=' . $next_step) . '";
                }, 1000);
            </script>';
        } else {
            echo '<div class="notice notice-success"><p>Todos los extractos de páginas han sido borrados.</p></div>';
        }
    }
    ?>

    <div class="wrap">
        <h1>Gestión de Extractos</h1>

        <form method="post">
            <?php submit_button('Copiar extractos a extracto_customizado', 'primary', 'copiar_extractos'); ?>
            <?php submit_button('Copiar extracto_customizado a extractos', 'primary', 'copiar_desde_custom'); ?>
        </form>

        <p>
            <a href="<?php echo esc_url(admin_url('admin.php?page=gestion-extractos&debug=debug&borrar_extractos_step_post=1')); ?>" class="button button-secondary" onclick="return confirm('¿Borrar extractos de ENTRADAS?');">
                Borrar extractos de entradas
            </a>
            <a href="<?php echo esc_url(admin_url('admin.php?page=gestion-extractos&debug=debug&borrar_extractos_step_page=1')); ?>" class="button button-secondary" onclick="return confirm('¿Borrar extractos de PÁGINAS?');">
                Borrar extractos de páginas
            </a>
        </p>
    </div>

    <?php
}

function copiar_extractos_a_custom_field()
{
    $args = [
        'post_type'      => ['post', 'page'],
        'post_status'    => 'any',
        'posts_per_page' => -1,
        'fields'         => 'ids',
    ];

    $query = new WP_Query($args);

    foreach ($query->posts as $post_id) {
        $excerpt = get_the_excerpt($post_id);
        if (!empty($excerpt)) {
            update_field('extracto_customizado', $excerpt, $post_id);
        }
    }
}

function copiar_desde_custom_field_a_extractos()
{
    $args = [
        'post_type'      => ['post', 'page'],
        'post_status'    => 'any',
        'posts_per_page' => -1,
        'fields'         => 'ids',
    ];

    $query = new WP_Query($args);

    foreach ($query->posts as $post_id) {
        $custom_excerpt = get_field('extracto_customizado', $post_id);
        if (!empty($custom_excerpt)) {
            wp_update_post([
                'ID'           => $post_id,
                'post_excerpt' => wp_strip_all_tags($custom_excerpt),
            ]);
        }
    }
}

function borrar_extractos_por_lotes($step, $limit = 100, $post_type = 'post')
{
    $offset = ($step - 1) * $limit;

    $args = [
        'post_type'      => $post_type,
        'post_status'    => 'any',
        'posts_per_page' => $limit,
        'offset'         => $offset,
        'fields'         => 'ids',
    ];

    $query = new WP_Query($args);

    foreach ($query->posts as $post_id) {
        wp_update_post([
            'ID'           => $post_id,
            'post_excerpt' => '',
        ]);
    }

    return count($query->posts);
}