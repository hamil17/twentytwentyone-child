<?php
function ceu_enqueue()
{
	wp_enqueue_style('ceu-style', get_stylesheet_directory_uri() .'/ceu/ceu-styles.css');
}
add_action('wp_enqueue_scripts', 'ceu_enqueue', 102);
