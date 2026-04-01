<?php
/**
 * Functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package WordPress
 * @subpackage Twenty_Twenty_One
 * @since Twenty Twenty-One 1.0
 */


include_once 'boo/functions-boo.php';

//Para mostrar solo 6 categorías por página
function modificar_query_para_categorias( $query ) {
    if ( $query->is_main_query() && ! is_admin() ) {
        if ( $query->is_category() ) {
            $query->set( 'posts_per_page', 6 ); 
        }
    }
}
add_action( 'pre_get_posts', 'modificar_query_para_categorias' );