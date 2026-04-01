<?php

function cargar_titulaciones(){
    
    $nonce = sanitize_text_field( $_POST['nonce_titulaciones'] );

    // if ( ! wp_verify_nonce( $nonce, 'nonce-titulaciones' ) ) {
    //     die ( 'Busted!');
    // }

    $tipo_escogido = $_POST['tipo_escogido'];

    // Estos coinciden los nombres en los terms del wordpress y la api de ISEP -> Certificación Oficial, Curso de Especialización, Título de experto, Título propio

    if($tipo_escogido == 'Grado Superior'){
        $tipo_escogido = 'Ciclo Formativo de Grado Superior';
    }elseif($tipo_escogido == 'Grado Medio'){
        $tipo_escogido = 'Ciclo Formativo de Grado Medio';
    }elseif($tipo_escogido == 'Cursos'){
        $tipo_escogido = 'Otros';
    }

    $incluir_especializacion = false;
    if ($tipo_escogido === 'Máster') {
        $incluir_especializacion = true;
    }

    $crm = new CRM();
	$titulaciones = $crm->get("studiesbybusinessunitparentchildinformation/100000002/ISEP");

    echo '<select name="titulacion" class="wpcf7-form-control wpcf7-select" aria-invalid="false">';
        echo '<option value="">Selecciona una titulación</option>';
        
        // foreach ($titulaciones as $titulacion){
        //     if($titulacion['Study']['DetailedTypeName'] == $tipo_escogido){
        //         echo '<option value="' . $titulacion['Study']['Name'] . '">' . $titulacion['Study']['Name'] . '</option>';
        //     }
        // }

        foreach ($titulaciones as $titulacion){
            $tipo = $titulacion['Study']['DetailedTypeName'];

            if ($tipo === $tipo_escogido || ($incluir_especializacion && $tipo === 'Curso de Especialización')) {
                $nombre = $titulacion['Study']['Name'];
                echo '<option value="' . esc_attr($nombre) . '">' . esc_html($nombre) . '</option>';
            }
        }

    echo '</select>';

	wp_reset_postdata();
    wp_die();
}
add_action( 'wp_ajax_nopriv_cargar-titulaciones', 'cargar_titulaciones' );
add_action( 'wp_ajax_cargar-titulaciones', 'cargar_titulaciones' );