<?php
//CUSTOM POST TYPE Instalaciones
function cpt_instalaciones() {

$labels = array(
    'name'                  => _x( 'Instalaciones', 'Post Type General Name', 'ONECEU' ),
    'singular_name'         => _x( 'Instalación', 'Post Type Singular Name', 'ONECEU' ),
    'menu_name'             => __( 'Instalaciones', 'ONECEU' ),
    'name_admin_bar'        => __( 'Instalaciones', 'ONECEU' ),
    'archives'              => __( 'Archivos de instalación', 'ONECEU' ),
    'attributes'            => __( 'Atributos de instalaciones', 'ONECEU' ),
    'parent_item_colon'     => __( 'Instalación padre', 'ONECEU' ),
    'all_items'             => __( 'Todos las instalaciones', 'ONECEU' ),
    'add_new_item'          => __( 'Añadir nueva instalación', 'ONECEU' ),
    'add_new'               => __( 'Añadir nueva', 'ONECEU' ),
    'new_item'              => __( 'Nueva instalación', 'ONECEU' ),
    'edit_item'             => __( 'Editar instalación', 'ONECEU' ),
    'update_item'           => __( 'Actualizar instalación', 'ONECEU' ),
    'view_item'             => __( 'Ver instalación', 'ONECEU' ),
    'view_items'            => __( 'Ver instalaciones', 'ONECEU' ),
    'search_items'          => __( 'Buscar instalación', 'ONECEU' ),
    'not_found'             => __( 'No encontrado', 'ONECEU' ),
    'not_found_in_trash'    => __( 'No encontrado en la papelera', 'ONECEU' ),
    'featured_image'        => __( 'Imagen destacada', 'ONECEU' ),
    'set_featured_image'    => __( 'Asignar imagen destacada', 'ONECEU' ),
    'remove_featured_image' => __( 'Quitar imagen destacada', 'ONECEU' ),
    'use_featured_image'    => __( 'Usar como imagen destacada', 'ONECEU' ),
    'insert_into_item'      => __( 'Insertar a la instalación', 'ONECEU' ),
    'uploaded_to_this_item' => __( 'Subido a esta instalación', 'ONECEU' ),
    'items_list'            => __( 'Lista de instalaciones', 'ONECEU' ),
    'items_list_navigation' => __( 'Navegacion lista de instalaciones', 'ONECEU' ),
    'filter_items_list'     => __( 'Filtrar lista de instalaciones', 'ONECEU' ),
);
$args = array(
    'label'                 => __( 'Instalación', 'ONECEU' ),
    'description'           => __( 'Post type de instalaciones', 'ONECEU' ),
    'labels'                => $labels,
    'supports'              => array( 'title', 'editor', 'thumbnail', 'custom-fields', 'excerpt' ),
    'hierarchical'          => false,
    'public'                => true,
    'show_ui'               => true,
    'show_in_menu'          => true,
    'menu_position'         => 6,
    'menu_icon'             => 'dashicons-tagcloud',
    'show_in_admin_bar'     => true,
    'show_in_nav_menus'     => true,
    'can_export'            => true,
    'rewrite'               => false,
    'has_archive'           => true,
    'exclude_from_search'   => true,
    'publicly_queryable'    => true,
    'capability_type'       => 'post',
    'show_in_rest'          => true,
);
register_post_type( 'instalacion', $args );

}
add_action( 'init', 'cpt_instalaciones', 0 );

function taxonomy_instalaciones() {

$labels = array(
    'name'                       => _x( 'Campus Instalaciones', 'Taxonomy General Name', 'ONECEU' ),
    'singular_name'              => _x( 'Campus', 'Taxonomy Singular Name', 'ONECEU' ),
    'menu_name'                  => __( 'Campus', 'ONECEU' ),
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
    'popular_items'              => __( 'Campus populares', 'ONECEU' ),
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
register_taxonomy( 'campus-instalaciones', array( 'instalacion' ), $args );

}
add_action( 'init', 'taxonomy_instalaciones', 0 );