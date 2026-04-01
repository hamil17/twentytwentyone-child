<?php

add_action('wpcf7_init', 'etiqueta_estudio');
function etiqueta_estudio() {
  	wpcf7_add_form_tag('estudio', 'etiqueta_estudio_handler');
}
function etiqueta_estudio_handler($tag){

	$objeto = get_queried_object();
	$objeto_id = $objeto->ID;
	$id_study = get_field('guid',$objeto_id);

	$oculto = '';

        $oculto .= '<input type="'.esc_attr('hidden').'" name="curso-id" value="'.esc_attr($id_study).'" />';

  	return $oculto;
}