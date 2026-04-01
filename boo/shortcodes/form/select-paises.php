<?php

add_action('wpcf7_init', 'etiqueta_paises');
function etiqueta_paises() {
  	wpcf7_add_form_tag(array('paises','paises*'), 'etiqueta_paises_handler', array('name-attr' => true));
}
function etiqueta_paises_handler($tag){
    $crm = new CRM();
    $paises = $crm->get("countries");
	$oculto = '';
    $oculto .= '<span class="wpcf7-form-control-wrap" data-name="pais">';
    
        $oculto .= '<select name="'.$tag->name.'" class="wpcf7-form-control wpcf7-select wpcf7-validates-as-required" aria-required="true" aria-invalid="false">';
            $oculto .= '<option value="" selected disabled>Elegir</option>';
            foreach($paises as $pais){
                if (!empty($pais['PhonePrefix']) && $pais['PhonePrefix'][0] !== '+') {
                    $prefijo = '+' . $pais['PhonePrefix'];
                } else {
                    $prefijo = $pais['PhonePrefix'];
                }
                $selected = ($pais['Name'] === 'ESPAÑA') ? ' selected' : '';

                $oculto .= '<option value="'.$pais['IdCountry'].'"'.$selected.' data-prefijo="'. $prefijo .'">'.$pais['Name'].'</option>';
            }
        $oculto .= '</select>';
    $oculto .= '</span>';
  	return $oculto;
}