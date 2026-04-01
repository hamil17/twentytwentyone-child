<?php

function cargar_modalidades(){
    
    $nonce = sanitize_text_field( $_POST['nonce_modalidades'] );

    // if ( ! wp_verify_nonce( $nonce, 'nonce-modalidades' ) ) {
    //     die ( 'Busted!');
    // }

    $campus_escogido = $_POST['campus_escogido'];
    $campus_nombre = $_POST['campus_nombre'];

    $crm = new CRM();
    $respond = $crm->get("configuration/currentYearISEP");

    $año_actual = $respond[0]['Value'];
    $consulta = "studyeditions/".$año_actual."/".$campus_escogido;
    $modalidades = $crm->get($consulta);


    if($campus_nombre == 'Online'){
        // $clase = 'disabled';
        $clase = '';
    }else{
        $clase = '';
    }

    if ($modalidades != null) {

        //esta linea ya la saca cf7 en este caso
        //echo '<span class="wpcf7-form-control-wrap" data-name="modalidad">';
            echo '<select name="modalidad" class="wpcf7-form-control wpcf7-select '.$clase.'" aria-invalid="false">';
                echo '<option value="">Selecciona una modalidad</option>';

                //aqui hay que hacer que si he pinchado en campus "Online" salga solo el <option> online y el resto no, y si he pinchado en campus madrid u otra cosa, salgan todos los option menos online
                foreach ($modalidades as $modalidad) {
                    if ($modalidad['OffertedInformation'] == true) {
                        if ($campus_nombre == 'Online' && $modalidad['ModalityName'] == 'Online') {
                            echo '<option value="' . $modalidad['Id'] . '" selected>' . $modalidad['ModalityName'] . '</option>';
                        } elseif ($campus_nombre != 'Online' && $modalidad['ModalityName'] != 'Online') {
                            echo '<option value="' . $modalidad['Id'] . '">' . $modalidad['ModalityName'] . '</option>';
                        }
                    }
                }
                

            echo '</select>';
            //echo '<input name="titulacion" type="hidden" value="'.$id.'">';
        //echo '</span>';
    }else{
        echo '<small>Modalidad única</small>';
        echo '<input name="titulacion" type="hidden" value="'.$id.'">';
        echo '<input name="modalidad" type="hidden" value="'.$id.'">';
    }
            
        

	wp_reset_postdata();
    wp_die();
}
add_action( 'wp_ajax_nopriv_cargar-modalidades', 'cargar_modalidades' );
add_action( 'wp_ajax_cargar-modalidades', 'cargar_modalidades' );