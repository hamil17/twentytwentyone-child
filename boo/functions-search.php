<?php

function modificar_query_categorias( $wp_query ) {
    if ( ! is_admin() && $wp_query->is_main_query() && $wp_query->is_category() ) {
        $wp_query->set( 'posts_per_page', 12 );
    }
}
add_action( 'pre_get_posts', 'modificar_query_categorias', 20, 1 );

// function modificar_query_search( $wp_query ) {
//     if ( ! is_admin() && $wp_query->is_main_query() && $wp_query->is_search() ) {
//         $wp_query->set('meta_key', 'orden');
//         $wp_query->set('orderby', array(
//             'meta_value_num' => 'ASC',
//             'title'          => 'ASC'
//         ));
//     }
// }
// add_action( 'pre_get_posts', 'modificar_query_search', 20, 1 );


// function custom_search_query_modifications( $query ) {
//     // Asegurar que no se aplique en el admin y que sea la consulta principal de búsqueda
//     if ( !is_admin() && $query->is_main_query() && $query->is_search() ) {

//         // Configuración general de la consulta
//         $paged = get_query_var('paged') ? get_query_var('paged') : ( get_query_var('page') ? get_query_var('page') : 1 );
//         $query->set( 'paged', $paged );
        
//         $query->set( 'posts_per_page', 16 );
//         $query->set( 'post_status', 'publish' );
//         $query->set( 'orderby', 'title' );
//         $query->set( 'order', 'ASC' );

//         $palabra   = isset( $_GET['s'] ) ? sanitize_text_field( $_GET['s'] ) : '';
//         $tipo      = isset( $_GET['tipo'] ) ? sanitize_text_field( $_GET['tipo'] ) : '';
//         $modalidad = isset( $_GET['modalidad'] ) ? sanitize_text_field( $_GET['modalidad'] ) : '';
//         $campus    = isset( $_GET['campus'] ) ? sanitize_text_field( $_GET['campus'] ) : '';

//         $tipo_buscador = isset( $_GET['tipo-buscador'] ) ? sanitize_text_field( $_GET['tipo-buscador'] ) : '';

//         $tax_query = array(); // Se inicia vacío

//         // Opción 1: Aplicar búsqueda de WordPress
//         if ( !empty( $palabra ) ) {
//             // esto en realidad ya lo hace wordpress por defecto
//             // $query->set( 's', $palabra );

//             // Verificar si la palabra clave existe como término en la taxonomía "busqueda"
//             $term = get_term_by( 'slug', sanitize_title( $palabra ), 'busqueda' );

//             //si existe pues buscar tambien por ese termino
//             if ( $term ) {
//                 $tax_query[] = array(
//                     'taxonomy' => 'busqueda',
//                     'field'    => 'slug',
//                     'terms'    => array( $term->slug ),
//                 );
//             }
//         }

//         // Opción 2: Aplicar filtros de taxonomía (AND entre tipo, modalidad y campus)
//         $terms = array_filter( array( $tipo, $modalidad, $campus ) ); // Filtra valores vacíos

//         if ( !empty( $terms ) ) {
//             $tax_query[] = array(
//                 'taxonomy' => 'busqueda',
//                 'field'    => 'slug',
//                 'terms'    => $terms,
//                 'operator' => 'AND'
//             );
//         }

//         // Aplicar tax_query solo si hay condiciones
//         if ( count( $tax_query ) > 1 ) {
//             // Si hay búsqueda y filtros, usa OR entre ellos
//             $query->set( 'tax_query', array_merge( array( 'relation' => 'OR' ), $tax_query ) );
//         } elseif ( count( $tax_query ) == 1 ) {
//             // Si solo hay filtros, aplica directamente sin OR
//             $query->set( 'tax_query', $tax_query );
//         }

//         // Verificar si el tipo-buscador es 'buscador-home' o 'buscador-campus'
//         if ( in_array( $tipo_buscador, array( 'buscador-home', 'buscador-campus' ) ) ) {
//             $query->set( 'post_type', 'page' );
//             $query->set( 'meta_query', array(
//                 array(
//                     'key'     => '_wp_page_template',
//                     'value'   => array('page-curso-campus.php', 'page-curso-general.php', 'page-listado-cursos.php'),
//                     'compare' => 'IN',
//                 ),
//             ));
//         }
//     }
// }
// add_action( 'pre_get_posts', 'custom_search_query_modifications' );

// add_filter('posts_where', function($where) use ($search_terms, $wpdb) {
//     if (!empty($search_terms)) {
//         $likes = [];
//         foreach ($search_terms as $term) {
//             $term = esc_sql($wpdb->esc_like($term));
//             $likes[] = "{$wpdb->posts}.post_title LIKE '%{$term}%'";
//             $likes[] = "{$wpdb->posts}.post_excerpt LIKE '%{$term}%'";
//             $likes[] = "{$wpdb->posts}.post_content LIKE '%{$term}%'";
//         }
//         $where .= ' AND (' . implode(' OR ', $likes) . ')';
//     }
//     return $where;
// });
