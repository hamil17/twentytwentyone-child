<?php
//CUSTOM TAXONOMY Busqueda
if ( ! function_exists( 'taxonomy_busqueda' ) ) {
    // Register Custom Taxonomy
    function taxonomy_busqueda() {

        $labels = array(
            'name'                       => _x( 'Búsquedas', 'Taxonomy General Name', 'ONECEU' ),
            'singular_name'              => _x( 'Búsqueda', 'Taxonomy Singular Name', 'ONECEU' ),
            'menu_name'                  => __( 'Búsqueda', 'ONECEU' ),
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
            'show_admin_column'          => false,
            'show_in_nav_menus'          => false,
            'show_tagcloud'              => true,
            'rewrite'                    => false,
            'show_in_rest'               => true,
        );
        register_taxonomy( 'busqueda', array( 'post','page' ), $args );
    }
    add_action( 'init', 'taxonomy_busqueda', 0 );
}