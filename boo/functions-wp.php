<?php
//DESACTIVAR VERIFICACIÓN EMAIL
add_filter( 'admin_email_check_interval', '__return_false' );

// Quitar <p> del contact form
add_filter( 'wpcf7_autop_or_not', '__return_false' );

//Añadir extracto a páginas
add_post_type_support( 'page', 'excerpt' );

// Esto es para que el max megamenu quede al ancho completo => Mete el logo del sitio en el primer item del menú
function add_first_nav_item($items, $args) {
	if ($args->theme_location == 'primary') {
        if (function_exists('the_custom_logo') && has_custom_logo()) {
            $logo = get_custom_logo();
        }
        // Añadimos el logo como el primer elemento del menú
        $items = '<li class="mega-menu-item mega-menu-item-type-custom mega-menu-item-object-custom mega-menu-item-has-children mega-menu-megamenu mega-align-bottom-left mega-menu-grid mega-menu-logo">' . $logo . '</li>' . $items;
    }
    return $items;
}
add_filter('wp_nav_menu_items', 'add_first_nav_item', 10, 2);

//FUNCIONES BACK WP

// Añadir columna de page template
add_filter('manage_pages_columns', 'add_page_template_column');
function add_page_template_column($columns) {
    $columns['page_template'] = 'Page Template';
    return $columns;
}

// Mostrar page template en columna page template
add_action('manage_pages_custom_column', 'show_page_template_column_data', 10, 2);
function show_page_template_column_data($column_name, $post_id) {
    if ('page_template' === $column_name) {
        $template = get_post_meta($post_id, '_wp_page_template', true);
        if ($template) {
            echo esc_html($template);
        } else {
            echo 'Default';
        }
    }
}

// Ordenar por page template
add_filter('manage_edit-page_sortable_columns', 'make_page_template_column_sortable');
function make_page_template_column_sortable($columns) {
    $columns['page_template'] = 'page_template';
    return $columns;
}

//Recoger paginas ordenadas
add_action('pre_get_posts', 'sort_pages_by_template');
function sort_pages_by_template($query) {
    if (!is_admin()) {
        return;
    }

    $orderby = $query->get('orderby');
    
    if ('page_template' === $orderby) {
        $query->set('meta_key', '_wp_page_template');
        $query->set('orderby', 'meta_value');
    }
}

add_action('restrict_manage_posts', 'filter_pages_by_template_dropdown');
function filter_pages_by_template_dropdown() {
    global $typenow;
    if ('page' === $typenow) {
        $selected = isset($_GET['page_template_filter']) ? $_GET['page_template_filter'] : '';
        echo '<select name="page_template_filter">';
        echo '<option value="">All Page Templates</option>';
        
        $templates = get_page_templates();
        ksort($templates);
        foreach (array_keys($templates) as $template_name) {
            $selected_attr = selected($selected, $templates[$template_name], false);
            echo "<option value='" . esc_attr($templates[$template_name]) . "' " . $selected_attr . ">" . esc_html($template_name) . "</option>";
        }
        
        echo '</select>';
    }
}
add_filter('parse_query', 'filter_pages_by_template');
function filter_pages_by_template($query) {
    global $pagenow;
    if ('edit.php' === $pagenow && isset($_GET['page_template_filter']) && $_GET['page_template_filter']) {
        $query->query_vars['meta_key'] = '_wp_page_template';
        $query->query_vars['meta_value'] = $_GET['page_template_filter'];
    }
}

function filter_posts_by_taxonomies( $query ) {
    global $pagenow;

    if ( is_admin() && $pagenow == 'edit.php' && $query->is_main_query() ) {
        $taxonomies = array('tipo', 'modalidad_tax', 'familia', 'campus_tax');
        $tax_query = array();

        foreach ($taxonomies as $taxonomy) {
            if ( isset( $_GET[$taxonomy] ) && $_GET[$taxonomy] ) {
                $tax_query[] = array(
                    'taxonomy' => $taxonomy,
                    'field'    => 'slug',
                    'terms'    => $_GET[$taxonomy]
                );
            }
        }

        if ( count( $tax_query ) > 1 ) {
            $tax_query['relation'] = 'AND';
        }

        if ( !empty( $tax_query ) ) {
            $query->set( 'tax_query', $tax_query );
        }
    }
}
add_action( 'pre_get_posts', 'filter_posts_by_taxonomies' );