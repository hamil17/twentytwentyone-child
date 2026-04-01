<?php
/**
 * Card Block template.
 *
 * @param array $block The block settings and attributes.
 */

// Load values and assign defaults.
$mostrar        = !empty(get_field( 'mostrar' )) ? get_field( 'mostrar' ) : '';
$organizacion_contenidos        = !empty(get_field( 'organizacion_contenidos' )) ? get_field( 'organizacion_contenidos' ) : '';
$tipo_fichas                    = !empty(get_field( 'tipo_fichas' )) ? get_field( 'tipo_fichas' ) : '';

$contenidos_tipo_full  = !empty(get_field_object( 'contenidos_tipo' )) ? get_field_object( 'contenidos_tipo' ) : array();
$contenidos_tipo_value = !empty($contenidos_tipo_full) ? $contenidos_tipo_full['value'] : array();
$contenidos_tipo_index = !empty($contenidos_tipo_full) ? $contenidos_tipo_full['sub_fields'] : array();

$contenidos_familia_profesional_full  = !empty(get_field_object( 'contenidos_familia_profesional' )) ? get_field_object( 'contenidos_familia_profesional' ) : array();
$contenidos_familia_profesional_value = !empty($contenidos_familia_profesional_full) ? $contenidos_familia_profesional_full['value'] : array();
$contenidos_familia_profesional_index = !empty($contenidos_familia_profesional_full) ? $contenidos_familia_profesional_full['sub_fields'] : array();

$campus_full  = !empty(get_field_object( 'campus' )) ? get_field_object( 'campus' ) : array();
$campus_value = !empty($campus_full) ? $campus_full['value'] : array();
$campus_index = !empty($campus_full) ? $campus_full['sub_fields'] : array();


// Support custom "anchor" values.
$anchor = '';
if ( ! empty( $block['anchor'] ) ) {
    $anchor = 'id="' . esc_attr( $block['anchor'] ) . '" ';
}

// Create class attribute allowing for custom "className" and "align" values.
$class_name = 's-estudios pb-xxl mb-xxl';
if ( ! empty( $block['className'] ) ) {
    $class_name .= ' ' . $block['className'];
}




if($mostrar === 'all'){
    include_once('listado-todas.php');
}elseif($mostrar === 'custom'){
    if($organizacion_contenidos === 'tipo'){
        include_once('listado-tipo.php');
    }elseif($organizacion_contenidos === 'familia'){
        include_once('listado-familia.php');
    }
}

?>

