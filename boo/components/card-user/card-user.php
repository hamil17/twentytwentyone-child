<?php
/**
 * Card User Block template.
 *
 * @param array $block The block settings and attributes.
 */

// Load values and assign defaults.
$imagen_card    = !empty(get_field( 'imagen_card' )) ? get_field( 'imagen_card' ) : '';
$cargo_user     = !empty(get_field( 'cargo_user' )) ? get_field( 'cargo_user' ) : '';
$nombre_user    = !empty(get_field( 'nombre_user' )) ? get_field( 'nombre_user' ) : '';
$email_user     = !empty(get_field( 'email_user' )) ? get_field( 'email_user' ) : '';
$linkedin_user  = !empty(get_field( 'linkedin_user' )) ? get_field( 'linkedin_user' ) : '';
$telefono_user  = !empty(get_field( 'telefono_user' )) ? get_field( 'telefono_user' ) : '';

// Support custom "anchor" values.
$anchor = '';
if ( ! empty( $block['anchor'] ) ) {
    $anchor = 'id="' . esc_attr( $block['anchor'] ) . '" ';
}

// Create class attribute allowing for custom "className" and "align" values.
$class_name = 'card card--user';
if ( ! empty( $block['className'] ) ) {
    $class_name .= ' ' . $block['className'];
}

?>

<?= render_card_user($anchor, $class_name, $imagen_card, $cargo_user, $nombre_user, $email_user, $linkedin_user, $telefono_user); ?>