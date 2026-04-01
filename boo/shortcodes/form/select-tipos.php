<?php

add_action('wpcf7_init', 'etiquetas_tipos');
function etiquetas_tipos() {
  	wpcf7_add_form_tag('tipos', 'etiqueta_tipos_handler');
}
function etiqueta_tipos_handler($tag){

	$oculto = '';

	// Obtener los términos de la taxonomía 'tipo'
    $terms = get_terms(array(
        'taxonomy'   => 'tipo',
        'hide_empty' => false,
    ));

    $oculto = '<span class="wpcf7-form-control-wrap" data-name="tipo">';
        $oculto .= '<select name="tipo" class="wpcf7-form-control wpcf7-select wpcf7-validates-as-required" aria-required="true" aria-invalid="false">';
            $oculto .= '<option value="">Selecciona un tipo de titulación</option>';
            foreach ($terms as $term) {
                $oculto .= '<option value="' . esc_attr($term->name) . '">' . esc_html($term->name) . '</option>';
            }
        $oculto .= '</select>';
    $oculto .= '</span>';

  	return $oculto;
}