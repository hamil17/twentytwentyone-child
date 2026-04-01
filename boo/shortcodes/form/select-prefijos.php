<?php

add_action('wpcf7_init', 'etiqueta_prefijos');
function etiqueta_prefijos() {
  	wpcf7_add_form_tag(array('prefijos','prefijos*'), 'etiqueta_prefijos_handler', array('name-attr' => true));
}
function etiqueta_prefijos_handler($tag){
	$oculto = '';
        $oculto .= '<input size="40" class="wpcf7-form-control wpcf7-text wpcf7-validates-as-required" aria-required="true" aria-invalid="false" value="+34" placeholder="Prefijo*" type="text" name="'.$tag->name.'" disabled>';
        $oculto .= '<input type="hidden" name="prefijo_hidden" value="+34">';
  	return $oculto;
}