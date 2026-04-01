<?php
//CUSTOM TAXONOMY Area de Estudio
if ( ! function_exists( 'taxonomy_familia' ) ) {
    // Register Custom Taxonomy
    function taxonomy_familia() {

        $labels = array(
            'name'                       => _x( 'Familias Profesionales', 'Taxonomy General Name', 'ONECEU' ),
            'singular_name'              => _x( 'Familia Profesional', 'Taxonomy Singular Name', 'ONECEU' ),
            'menu_name'                  => __( 'Familia Profesional', 'ONECEU' ),
            'all_items'                  => __( 'All Items', 'ONECEU' ),
            'parent_item'                => __( 'Parent Item', 'ONECEU' ),
            'parent_item_colon'          => __( 'Parent Item:', 'ONECEU' ),
            'new_item_name'              => __( 'New Item Name', 'ONECEU' ),
            'add_new_item'               => __( 'Add New Item', 'ONECEU' ),
            'edit_item'                  => __( 'Edit Item', 'ONECEU' ),
            'update_item'                => __( 'Update Item', 'ONECEU' ),
            'view_item'                  => __( 'View Item', 'ONECEU' ),
            'separate_items_with_commas' => __( 'Separate items with commas', 'ONECEU' ),
            'add_or_remove_items'        => __( 'Add or remove items', 'ONECEU' ),
            'choose_from_most_used'      => __( 'Choose from the most used', 'ONECEU' ),
            'popular_items'              => __( 'Popular Items', 'ONECEU' ),
            'search_items'               => __( 'Search Items', 'ONECEU' ),
            'not_found'                  => __( 'Not Found', 'ONECEU' ),
            'no_terms'                   => __( 'No items', 'ONECEU' ),
            'items_list'                 => __( 'Items list', 'ONECEU' ),
            'items_list_navigation'      => __( 'Items list navigation', 'ONECEU' ),
        );
        $args = array(
            'labels'                     => $labels,
            'hierarchical'               => false,
            'public'                     => true,
            'show_ui'                    => true,
            'show_admin_column'          => true,
            'show_in_nav_menus'          => true,
            'show_tagcloud'              => true,
            'rewrite'                    => false,
            'show_in_rest'               => true,
        );
        register_taxonomy( 'familia', array( 'page' ), $args );

    }
    add_action( 'init', 'taxonomy_familia', 0 );
}
// Add filter dropdown for 'tipo' taxonomy in admin list screen
function add_familia_taxonomy_filter_to_admin( $post_type ) {
    // Only add filter for posts and pages
    if ( in_array( $post_type, array( 'page' ) ) ) {
        $taxonomy = 'familia'; // Replace with your taxonomy slug
        $taxonomy_obj = get_taxonomy( $taxonomy );

        // Only proceed if taxonomy exists
        if ( $taxonomy_obj ) {
            $terms = get_terms( array(
                'taxonomy' => $taxonomy,
                'hide_empty' => false,
            ) );

            if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
                echo '<select name="' . esc_attr( $taxonomy ) . '" class="postform">';
                echo '<option value="">' . esc_html__( 'All ', 'ONECEU' ) . esc_html( $taxonomy_obj->labels->name ) . '</option>';

                foreach ( $terms as $term ) {
                    printf(
                        '<option value="%1$s" %2$s>%3$s</option>',
                        esc_attr( $term->slug ),
                        ( isset( $_GET[ $taxonomy ] ) && $_GET[ $taxonomy ] === $term->slug ) ? 'selected="selected"' : '',
                        esc_html( $term->name )
                    );
                }

                echo '</select>';
            }
        }
    }
}
add_action( 'restrict_manage_posts', 'add_familia_taxonomy_filter_to_admin' );