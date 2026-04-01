<?php

add_action('wpcf7_init', 'etiquetas_modalidad');
function etiquetas_modalidad() {
  	wpcf7_add_form_tag('modalidad', 'etiqueta_modalidad_handler');
}
function etiqueta_modalidad_handler($tag){

	$objeto = get_queried_object();
	$objeto_id = $objeto->ID;
	$id_study = get_field('guid', $objeto_id);

	$oculto = '';

	$crm = new CRM();
	$titulacion = $crm->get("studiesbybusinessunitparentchildinformation/100000002/ISEP");

	foreach ($titulacion as $item){
		if($item['Study']['IdStudy'] == $id_study){

            $respond = $crm->get("configuration/currentYearISEP");

			$año_actual = $respond[0]['Value'];
			$id = $item['Study']['IdStudy'];
			$consulta = "studyeditions/".$año_actual."/".$id;
			$modalidades = $crm->get($consulta);

            // echo "<pre>";
            // print_r($modalidades);
            // echo "</pre>";

            foreach ($modalidades as $modalidad){
                if($modalidad['OffertedInformation'] == true && $modalidad['ModalityName'] == 'Online') {
                    $oculto .= '<input type="'.esc_attr('hidden').'" name="modalidad" value="'.$modalidad['Id'].'" />';
                    // $oculto .= '<p>'.$modalidad['ModalityName'].'</p>';
                }
            }
					
		}
	}

  	return $oculto;
}