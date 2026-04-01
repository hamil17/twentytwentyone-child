<?php

add_action('wpcf7_init', 'etiquetas_campuses');
function etiquetas_campuses() {
  	wpcf7_add_form_tag('campuses', 'etiqueta_campuses_handler');
}
function etiqueta_campuses_handler($tag){

	$oculto = '';

	$objeto = get_queried_object();
	$objeto_id = $objeto->ID;
	$nombre_post = get_the_title($objeto_id);

    $crm = new CRM();
	$titulaciones = $crm->get("studiesbybusinessunitparentchildinformation/100000002/ISEP");

    $campuses = array();

    foreach ($titulaciones as $titulacion){

        $nombre_post_limpio = trim($nombre_post);
        $nombre_titulacion_limpio = trim($titulacion['Study']['Name']);

        // Determinar cuál es el haystack y cuál el needle
        if (strlen($nombre_post_limpio) >= strlen($nombre_titulacion_limpio)) {
            $haystack = $nombre_post_limpio;
            $needle = $nombre_titulacion_limpio;
        } else {
            $haystack = $nombre_titulacion_limpio;
            $needle = $nombre_post_limpio;
        }

        // Verificar si una cadena contiene a la otra
        if (str_contains($haystack, $needle)) {
            $id_study_campus = $titulacion['Study']['IdStudy'];
            $nombre_campus = $titulacion['Study']['Campus'];

            $campuses[$nombre_campus] = $id_study_campus;
        }

        // if (str_contains($titulacion['Study']['Name'], $nombre_post)) {
        //     $id_study_campus = $titulacion['Study']['IdStudy'];
        //     $nombre_campus = $titulacion['Study']['Campus'];

        //     $campuses[$nombre_campus] = $id_study_campus;
        // }
    }

    $oculto .= '<span class="wpcf7-form-control-wrap" data-name="campus">';
        $oculto .= '<select name="campus" class="wpcf7-form-control wpcf7-select" aria-invalid="false">';
            $oculto .= '<option value="">Selecciona un campus</option>';

            foreach ($campuses as $campus_nombre => $campus_id) {
                if($campus_nombre == "Madrid"){
                    $oculto .= comprobar_Online($campus_id, $campus_nombre);
                }else{
                    $oculto .= '<option value="' . esc_attr($campus_id) . '">' . esc_html($campus_nombre) . '</option>';
                }
            }

        $oculto .= '</select>';
    $oculto .= '</span>';

  	return $oculto;
}

function comprobar_Online($campus_id, $campus_nombre){
    $crm = new CRM();
    $respond = $crm->get("configuration/currentYearISEP");

    $año_actual = $respond[0]['Value'];
    $consulta = "studyeditions/".$año_actual."/".$campus_id;
    $modalidades = $crm->get($consulta);
    
    $output = '';
    
    foreach ($modalidades as $modalidad){
        if($modalidad['OffertedInformation'] == true) {
            if($modalidad['ModalityName'] == "Online"){
                $output .= '<option value="' . esc_attr($campus_id) . '">Online</option>';
            }else{
                $output .= '<option value="' . esc_attr($campus_id) . '">' . esc_html($campus_nombre) . '</option>';
            }
        }
    }

    return $output;

}