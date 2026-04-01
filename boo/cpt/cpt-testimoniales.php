<?php
//CUSTOM POST TYPE Testimoniales
function cpt_testimoniales() {

$labels = array(
    'name'                  => _x( 'Testimoniales', 'Post Type General Name', 'ONECEU' ),
    'singular_name'         => _x( 'Testimonial', 'Post Type Singular Name', 'ONECEU' ),
    'menu_name'             => __( 'Testimoniales', 'ONECEU' ),
    'name_admin_bar'        => __( 'Testimoniales', 'ONECEU' ),
    'archives'              => __( 'Archivos de testimonial', 'ONECEU' ),
    'attributes'            => __( 'Atributos de testimoniales', 'ONECEU' ),
    'parent_item_colon'     => __( 'Testimonial padre', 'ONECEU' ),
    'all_items'             => __( 'Todos los testimoniales', 'ONECEU' ),
    'add_new_item'          => __( 'Añadir nuevo testimonial', 'ONECEU' ),
    'add_new'               => __( 'Añadir nuevo', 'ONECEU' ),
    'new_item'              => __( 'Nueva testimonial', 'ONECEU' ),
    'edit_item'             => __( 'Editar testimonial', 'ONECEU' ),
    'update_item'           => __( 'Actualizar testimonial', 'ONECEU' ),
    'view_item'             => __( 'Ver testimonial', 'ONECEU' ),
    'view_items'            => __( 'Ver testimoniales', 'ONECEU' ),
    'search_items'          => __( 'Buscar testimonial', 'ONECEU' ),
    'not_found'             => __( 'No encontrado', 'ONECEU' ),
    'not_found_in_trash'    => __( 'No encontrado en la papelera', 'ONECEU' ),
    'featured_image'        => __( 'Imagen destacada', 'ONECEU' ),
    'set_featured_image'    => __( 'Asignar imagen destacada', 'ONECEU' ),
    'remove_featured_image' => __( 'Quitar imagen destacada', 'ONECEU' ),
    'use_featured_image'    => __( 'Usar como imagen destacada', 'ONECEU' ),
    'insert_into_item'      => __( 'Insertar a la testimonial', 'ONECEU' ),
    'uploaded_to_this_item' => __( 'Subido a esta testimonial', 'isep' ),
    'items_list'            => __( 'Lista de testimoniales', 'isep' ),
    'items_list_navigation' => __( 'Navegacion lista de testimoniales', 'isep' ),
    'filter_items_list'     => __( 'Filtrar lista de testimoniales', 'isep' ),
);
$args = array(
    'label'                 => __( 'Testimonial', 'isep' ),
    'description'           => __( 'Post type de testimoniales', 'isep' ),
    'labels'                => $labels,
    'supports'              => array( 'title', 'editor', 'thumbnail', 'custom-fields', 'excerpt' ),
    //'taxonomies'            => array( 'tipos-testimonial', 'tags-testimonial' ),
    'hierarchical'          => false,
    'public'                => true,
    'show_ui'               => true,
    'show_in_menu'          => true,
    'menu_position'         => 6,
    'menu_icon'             => 'dashicons-format-status',
    'show_in_admin_bar'     => true,
    'show_in_nav_menus'     => true,
    'can_export'            => true,
    'has_archive'           => true,
    'rewrite'               => false,
    'exclude_from_search'   => true,
    'publicly_queryable'    => true,
    'capability_type'       => 'post',
    'show_in_rest'          => true,
);
register_post_type( 'testimonial', $args );

}
add_action( 'init', 'cpt_testimoniales', 0 );

function taxonomy_testimoniales() {

$labels = array(
    'name'                       => _x( 'Categorías Testimoniales', 'Taxonomy General Name', 'ONECEU' ),
    'singular_name'              => _x( 'Categoría', 'Taxonomy Singular Name', 'ONECEU' ),
    'menu_name'                  => __( 'Categorías', 'ONECEU' ),
    'all_items'                  => __( 'Todas las categorías', 'ONECEU' ),
    'parent_item'                => __( 'Categoría padre', 'ONECEU' ),
    'parent_item_colon'          => __( 'Categoría padre:', 'ONECEU' ),
    'new_item_name'              => __( 'Nueva Categoría', 'ONECEU' ),
    'add_new_item'               => __( 'Añadir nueva categoría', 'ONECEU' ),
    'edit_item'                  => __( 'Editar categoría', 'ONECEU' ),
    'update_item'                => __( 'Actualizar categoría', 'ONECEU' ),
    'view_item'                  => __( 'Ver categoría', 'ONECEU' ),
    'separate_items_with_commas' => __( 'Separa categorías por comas', 'ONECEU' ),
    'add_or_remove_items'        => __( 'Añadir o quitar categorías', 'ONECEU' ),
    'choose_from_most_used'      => __( 'Escoger de las mas usadas', 'ONECEU' ),
    'popular_items'              => __( 'Categorías populares', 'ONECEU' ),
    'search_items'               => __( 'Buscar categorías', 'ONECEU' ),
    'not_found'                  => __( 'No encontrado', 'ONECEU' ),
    'no_terms'                   => __( 'No hay categorías', 'ONECEU' ),
    'items_list'                 => __( 'Lista de categorías', 'ONECEU' ),
    'items_list_navigation'      => __( 'Navegación Lista de categorías', 'ONECEU' ),
);
$args = array(
    'labels'                     => $labels,
    'hierarchical'               => false,
    'public'                     => true,
    'show_ui'                    => true,
    'show_admin_column'          => true,
    'show_in_nav_menus'          => true,
    'show_tagcloud'              => true,
    'show_in_rest'               => true,
);
register_taxonomy( 'tipos-testimonial', array( 'testimonial' ), $args );

}
add_action( 'init', 'taxonomy_testimoniales', 0 );