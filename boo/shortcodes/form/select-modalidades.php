<?php

add_action('wpcf7_init', 'etiquetas_modalidades');
function etiquetas_modalidades() {
  	wpcf7_add_form_tag('modalidades', 'etiqueta_modalidades_handler');
}
function etiqueta_modalidades_handler($tag){

	$objeto = get_queried_object();
	$objeto_id = $objeto->ID;
	$id_study = get_field('guid',$objeto_id);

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

			//todo esto es para añadir las modalidades del año anterior, que en ISEP lo pidieron por alguna razon

            // if (is_page()) {

            //     $template_slug = get_page_template_slug($objeto);

            //     if($template_slug === 'page-curso-general.php' || $template_slug === 'page-curso-campus.php'){ 

            //         $años = $crm->get("common/getglobaloptionset/new_curso_acad");
            //         $año_anterior = null;
            //         $valor = null;

            //         foreach ($años as $index => $año) {
            //             if ($año['Value'] == $año_actual && $valor !== null) {
            //                 $año_anterior = $valor;
            //                 break;
            //             }
            //             $valor = $año['Value'];
            //         }

            //         $consulta_adicional = "studyeditions/".$año_anterior."/".$id;
			//         $modalidades_adicionales = $crm->get($consulta_adicional);

            //         $modalidades = array_merge($modalidades, $modalidades_adicionales);
                    
            //     }
            // }

			if ($modalidades != null) {

				$oculto .= '<span class="wpcf7-form-control-wrap" data-name="modalidad">';
					$oculto .= '<select name="modalidad" id="modalidad" class="wpcf7-form-control wpcf7-select wpcf7-validates-as-required" aria-required="true" aria-invalid="false">';
						$oculto .= '<option value="">Selecciona una modalidad</option>';

						foreach ($modalidades as $modalidad){
							if($modalidad['OffertedInformation'] == true) {
								$oculto .= '<option value="'.$modalidad['Id'].'">'.$modalidad['ModalityName'].'</option>';
							}
						}

					$oculto .= '</select>';
					// $oculto .= '<span class="wpcf7-not-valid-tip" aria-hidden="true" style="display:none;">El campo es obligatorio.</span>';
				$oculto .= '</span>';
			}else{
				echo '<small>Modalidad única</small>';
				echo '<input name="titulacion" type="hidden" value="'.$id.'">';
				echo '<input name="modalidad" type="hidden" value="'.$id.'">';
			}
			
		}
	}

  	return $oculto;
}