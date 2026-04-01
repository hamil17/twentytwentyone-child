<?php

function cargar_campuses(){
    
    $nonce = sanitize_text_field( $_POST['nonce_campuses'] );

    // if ( ! wp_verify_nonce( $nonce, 'nonce-campuses' ) ) {
    //     die ( 'Busted!');
    // }

    $titulacion_escogida = $_POST['titulacion_escogida'];

    $crm = new CRM();
	$titulaciones = $crm->get("studiesbybusinessunitparentchildinformation/100000002/ISEP");

    $campuses = array();

    foreach ($titulaciones as $titulacion){
        if($titulacion['Study']['Name'] == $titulacion_escogida){
            $id_study_campus = $titulacion['Study']['IdStudy'];
            $nombre_campus = $titulacion['Study']['Campus'];

            $campuses[$nombre_campus] = $id_study_campus;
        }
    }

    echo '<select name="campus" class="wpcf7-form-control wpcf7-select" aria-invalid="false">';
        echo '<option value="">Selecciona un campus</option>';

        foreach ($campuses as $campus_nombre => $campus_id) {
            if(comprobarOnline($campus_id)){
                $campuses["Online"] = $campus_id;
                break;
            }
        }
        
        foreach ($campuses as $campus_nombre => $campus_id) {
            echo '<option value="' . esc_attr($campus_id) . '">' . esc_html($campus_nombre) . '</option>';
        }

    echo '</select>';

	wp_reset_postdata();
    wp_die();
}
add_action( 'wp_ajax_nopriv_cargar-campuses', 'cargar_campuses' );
add_action( 'wp_ajax_cargar-campuses', 'cargar_campuses' );

function comprobarOnline($campus_id){
    $crm = new CRM();
    $respond = $crm->get("configuration/currentYearISEP");

    $año_actual = $respond[0]['Value'];
    $consulta = "studyeditions/".$año_actual."/".$campus_id;
    $modalidades = $crm->get($consulta);
    

    foreach ($modalidades as $modalidad){
        if($modalidad['OffertedInformation'] == true) {
            if($modalidad['ModalityName'] == "Online"){
                return true;
            }
        }
    }

}