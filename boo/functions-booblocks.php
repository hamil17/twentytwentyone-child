<?php
function boo_register_acf_blocks() {
    /**
     * We register our block's with WordPress's handy
     * register_block_type();
     *
     * @link https://developer.wordpress.org/reference/functions/register_block_type/
     */
    register_block_type( __DIR__ . '/components/card' );
    register_block_type( __DIR__ . '/components/card-user' );
    register_block_type( __DIR__ . '/components/card-link' );
    register_block_type( __DIR__ . '/components/hero-banner' );
    register_block_type( __DIR__ . '/components/main-slider' );
    register_block_type( __DIR__ . '/components/video-banner' );
    register_block_type( __DIR__ . '/components/content-data' );
    register_block_type( __DIR__ . '/components/testimonial' );
    register_block_type( __DIR__ . '/components/content-banner' );
    register_block_type( __DIR__ . '/components/informacion-curso' );
    register_block_type( __DIR__ . '/components/estudios-destacados-FP' );
    register_block_type( __DIR__ . '/components/actualidad-list-FP' );
    register_block_type( __DIR__ . '/components/listado-estudios-FP' );
    register_block_type( __DIR__ . '/components/plan-estudios' );
    register_block_type( __DIR__ . '/components/donde-cursar-FP' );
    register_block_type( __DIR__ . '/components/estudios-fp-universidad' );
    register_block_type( __DIR__ . '/components/donde-estamos-FP' );
    register_block_type( __DIR__ . '/components/menu-campus' );
    register_block_type( __DIR__ . '/components/secretaria-fp' );
    register_block_type( __DIR__ . '/components/ultimas-noticias' );
    register_block_type( __DIR__ . '/components/descubre-nuestros-campus' );
    register_block_type( __DIR__ . '/components/comunicacion-fp' );
    register_block_type( __DIR__ . '/components/contacto-fp' );
    register_block_type( __DIR__ . '/components/tabs-admision' );
    
}
add_action( 'init', 'boo_register_acf_blocks' );

//RENDERS
require_once(get_stylesheet_directory( ).'/boo/components/renders/render-actualidadBlock.php');
require_once(get_stylesheet_directory( ).'/boo/components/renders/render-card-degrees.php');
require_once(get_stylesheet_directory( ).'/boo/components/renders/render-card-post.php');
require_once(get_stylesheet_directory( ).'/boo/components/renders/render-card-user.php');
require_once(get_stylesheet_directory( ).'/boo/components/renders/render-estudiosSlider-relacionados.php');
require_once(get_stylesheet_directory( ).'/boo/components/renders/render-estudiosSlider.php');
require_once(get_stylesheet_directory( ).'/boo/components/renders/render-resultado.php');
require_once(get_stylesheet_directory( ).'/boo/components/renders/render-testimonial.php');