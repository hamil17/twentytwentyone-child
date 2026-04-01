<?php


function antes_del_correo($contact_form){

	$form_id = $contact_form->id();
    $crm = new CRM();

    //campus
    if($form_id == 2860) {
        
    	$nombre = sanitize_text_field($_POST['nombre']);
        $apellido1 = sanitize_text_field($_POST['apellido-1']);
        $apellido2 = sanitize_text_field($_POST['apellido-2']);
        $email = sanitize_text_field($_POST['email']);
        $pais = sanitize_text_field($_POST['pais']);
        $prefijo = sanitize_text_field($_POST['prefijo_hidden']);
        $telefono = sanitize_text_field($_POST['telefono']);

        $Id_study = sanitize_text_field($_POST['curso-id']);
        $modalidad = sanitize_text_field($_POST['modalidad']);

        $gclid = sanitize_text_field($_POST['gclid_field']);

        //ESPAÑA
        if($pais == '95ef97f0-f1d1-e311-9bfe-d89d6765d360'){
            $internacional = 0;
        }else{
            $internacional = 1;
        }

        $UtmSource = isset($_POST['utm_source']) ? sanitize_text_field($_POST['utm_source']) : null;
        $UtmContent = isset($_POST['utm_content']) ? sanitize_text_field($_POST['utm_content']) : null;
        $UtmMedium = isset($_POST['utm_medium']) ? sanitize_text_field($_POST['utm_medium']) : null;
        $UtmTerm = isset($_POST['utm_term']) ? sanitize_text_field($_POST['utm_term']) : null;
        $UtmPais = isset($_POST['utm_pais']) ? sanitize_text_field($_POST['utm_pais']) : null;
        $UtmCampaign = isset($_POST['utm_campaign']) ? sanitize_text_field($_POST['utm_campaign']) : null;
        $UtmUnidadNegocio = isset($_POST['utm_unidadnegocio']) ? sanitize_text_field($_POST['utm_unidadnegocio']) : null;

        $si = array(
            'RequestType' => '100000002',
            'Owner' => '36C84AD0-EF32-E611-8156-C4346BAD4098',
            'IsInternational' => $internacional,
            'Firstname' => $nombre,
            'Middlename' => $apellido1,
            'Lastname' => $apellido2,
            'Email' => $email,
            'Country' => $pais,
            'Mobilephone' => $prefijo . $telefono,
            'IdStudy' => $Id_study,
            'Edition' => $modalidad,
            'Campaign' => 'e3a86182-ca33-e611-8152-c4346bad628c',
            'DisclaimerAccepted' => 'Si acepto las siguientes clausulas legales: Información básica sobre Protección de Datos (Solicitud de Información) Responsable Fundación Universitaria San Pablo CEU (en adelante, FUSP-CEU). Finalidad Atender la solicitud de información y mantenerle informado sobre iniciativas de su interés. Está prevista la elaboración de perfiles.Legitimación Consentimiento del interesado. Destinatarios   Está prevista la cesión de datos de carácter personal a fundaciones y entidades vinculadas con el CEU (ver información adicional). No están previstas transferencias internacionales de datos. Derechos Acceso, rectificación, limitación del tratamiento y a presentar reclamaciones ante las autoridades de control, así como otros derechos, tal y como se explica en la información adicional. Información adicional. Puede consultar la información adicional y detallada sobre Protección de datos en nuestra página web: http://www.ceu.es/protecciondatossolicitudinformacion La aceptación y envío de la presente solicitud implica la aceptación de todas sus cláusulas.',
            'UtmSource' => $UtmSource,
            'UtmContent' => $UtmContent,
            'UtmMedium' => $UtmMedium,
            'UtmTerm' => $UtmTerm,
            'UtmPais' => $UtmPais,
            'UtmCampaign' => $UtmCampaign,
            'UtmUnidadNegocio' => $UtmUnidadNegocio,
            'UtmGclid' => $gclid,
            "BulkEmail" => 1,
        );

    }

    //campus online
    if($form_id == 2861) {
        
    	$nombre = sanitize_text_field($_POST['nombre']);
        $apellido1 = sanitize_text_field($_POST['apellido-1']);
        $apellido2 = sanitize_text_field($_POST['apellido-2']);
        $email = sanitize_text_field($_POST['email']);
        $pais = sanitize_text_field($_POST['pais']);
        $prefijo = sanitize_text_field($_POST['prefijo_hidden']);
        $telefono = sanitize_text_field($_POST['telefono']);

        $Id_study = sanitize_text_field($_POST['curso-id']);
        $modalidad = sanitize_text_field($_POST['modalidad']);

        $gclid = sanitize_text_field($_POST['gclid_field']);

        //ESPAÑA
        if($pais == '95ef97f0-f1d1-e311-9bfe-d89d6765d360'){
            $internacional = 0;
        }else{
            $internacional = 1;
        }

        $UtmSource = isset($_POST['utm_source']) ? sanitize_text_field($_POST['utm_source']) : null;
        $UtmContent = isset($_POST['utm_content']) ? sanitize_text_field($_POST['utm_content']) : null;
        $UtmMedium = isset($_POST['utm_medium']) ? sanitize_text_field($_POST['utm_medium']) : null;
        $UtmTerm = isset($_POST['utm_term']) ? sanitize_text_field($_POST['utm_term']) : null;
        $UtmPais = isset($_POST['utm_pais']) ? sanitize_text_field($_POST['utm_pais']) : null;
        $UtmCampaign = isset($_POST['utm_campaign']) ? sanitize_text_field($_POST['utm_campaign']) : null;
        $UtmUnidadNegocio = isset($_POST['utm_unidadnegocio']) ? sanitize_text_field($_POST['utm_unidadnegocio']) : null;

        $si = array(
            'RequestType' => '100000002',
            'Owner' => '36C84AD0-EF32-E611-8156-C4346BAD4098',
            'IsInternational' => $internacional,
            'Firstname' => $nombre,
            'Middlename' => $apellido1,
            'Lastname' => $apellido2,
            'Email' => $email,
            'Country' => $pais,
            'Mobilephone' => $prefijo . $telefono,
            'IdStudy' => $Id_study,
            'Edition' => $modalidad,
            'Campaign' => 'e3a86182-ca33-e611-8152-c4346bad628c',
            'DisclaimerAccepted' => 'Si acepto las siguientes clausulas legales: Información básica sobre Protección de Datos (Solicitud de Información) Responsable Fundación Universitaria San Pablo CEU (en adelante, FUSP-CEU). Finalidad Atender la solicitud de información y mantenerle informado sobre iniciativas de su interés. Está prevista la elaboración de perfiles.Legitimación Consentimiento del interesado. Destinatarios   Está prevista la cesión de datos de carácter personal a fundaciones y entidades vinculadas con el CEU (ver información adicional). No están previstas transferencias internacionales de datos. Derechos Acceso, rectificación, limitación del tratamiento y a presentar reclamaciones ante las autoridades de control, así como otros derechos, tal y como se explica en la información adicional. Información adicional. Puede consultar la información adicional y detallada sobre Protección de datos en nuestra página web: http://www.ceu.es/protecciondatossolicitudinformacion La aceptación y envío de la presente solicitud implica la aceptación de todas sus cláusulas.',
            'UtmSource' => $UtmSource,
            'UtmContent' => $UtmContent,
            'UtmMedium' => $UtmMedium,
            'UtmTerm' => $UtmTerm,
            'UtmPais' => $UtmPais,
            'UtmCampaign' => $UtmCampaign,
            'UtmUnidadNegocio' => $UtmUnidadNegocio,
            'UtmGclid' => $gclid,
            "BulkEmail" => 1,
        );

    }

    //fp general
    if($form_id == 2862) {
        
    	$nombre = sanitize_text_field($_POST['nombre']);
        $apellido1 = sanitize_text_field($_POST['apellido-1']);
        $apellido2 = sanitize_text_field($_POST['apellido-2']);
        $email = sanitize_text_field($_POST['email']);
        $pais = sanitize_text_field($_POST['pais']);
        $prefijo = sanitize_text_field($_POST['prefijo_hidden']);
        $telefono = sanitize_text_field($_POST['telefono']);

        $campus = sanitize_text_field($_POST['campus']);
        $modalidad = sanitize_text_field($_POST['modalidad']);

        $gclid = sanitize_text_field($_POST['gclid_field']);

        //ESPAÑA
        if($pais == '95ef97f0-f1d1-e311-9bfe-d89d6765d360'){
            $internacional = 0;
        }else{
            $internacional = 1;
        }

        $UtmSource = isset($_POST['utm_source']) ? sanitize_text_field($_POST['utm_source']) : null;
        $UtmContent = isset($_POST['utm_content']) ? sanitize_text_field($_POST['utm_content']) : null;
        $UtmMedium = isset($_POST['utm_medium']) ? sanitize_text_field($_POST['utm_medium']) : null;
        $UtmTerm = isset($_POST['utm_term']) ? sanitize_text_field($_POST['utm_term']) : null;
        $UtmPais = isset($_POST['utm_pais']) ? sanitize_text_field($_POST['utm_pais']) : null;
        $UtmCampaign = isset($_POST['utm_campaign']) ? sanitize_text_field($_POST['utm_campaign']) : null;
        $UtmUnidadNegocio = isset($_POST['utm_unidadnegocio']) ? sanitize_text_field($_POST['utm_unidadnegocio']) : null;

        $si = array(
            'RequestType' => '100000002',
            'Owner' => '36C84AD0-EF32-E611-8156-C4346BAD4098',
            'IsInternational' => $internacional,
            'Firstname' => $nombre,
            'Middlename' => $apellido1,
            'Lastname' => $apellido2,
            'Email' => $email,
            'Country' => $pais,
            'Mobilephone' => $prefijo . $telefono,
            'IdStudy' => $campus,
            'Edition' => $modalidad,
            'Campaign' => 'e3a86182-ca33-e611-8152-c4346bad628c',
            'DisclaimerAccepted' => 'Si acepto las siguientes clausulas legales: Información básica sobre Protección de Datos (Solicitud de Información) Responsable Fundación Universitaria San Pablo CEU (en adelante, FUSP-CEU). Finalidad Atender la solicitud de información y mantenerle informado sobre iniciativas de su interés. Está prevista la elaboración de perfiles.Legitimación Consentimiento del interesado. Destinatarios   Está prevista la cesión de datos de carácter personal a fundaciones y entidades vinculadas con el CEU (ver información adicional). No están previstas transferencias internacionales de datos. Derechos Acceso, rectificación, limitación del tratamiento y a presentar reclamaciones ante las autoridades de control, así como otros derechos, tal y como se explica en la información adicional. Información adicional. Puede consultar la información adicional y detallada sobre Protección de datos en nuestra página web: http://www.ceu.es/protecciondatossolicitudinformacion La aceptación y envío de la presente solicitud implica la aceptación de todas sus cláusulas.',
            'UtmSource' => $UtmSource,
            'UtmContent' => $UtmContent,
            'UtmMedium' => $UtmMedium,
            'UtmTerm' => $UtmTerm,
            'UtmPais' => $UtmPais,
            'UtmCampaign' => $UtmCampaign,
            'UtmUnidadNegocio' => $UtmUnidadNegocio,
            'UtmGclid' => $gclid,
            "BulkEmail" => 1,
        );

    }

    //form mas informacion
    if($form_id == 1175) {
        
    	$nombre = sanitize_text_field($_POST['nombre']);
        $apellido1 = sanitize_text_field($_POST['apellido-1']);
        $apellido2 = sanitize_text_field($_POST['apellido-2']);
        $email = sanitize_text_field($_POST['email']);
        $pais = sanitize_text_field($_POST['pais']);
        $prefijo = sanitize_text_field($_POST['prefijo_hidden']);
        $telefono = sanitize_text_field($_POST['telefono']);

        // $tipo = sanitize_text_field($_POST['tipo']);
        // $titulacion = sanitize_text_field($_POST['titulacion']);
        $campus = sanitize_text_field($_POST['campus']);
        $modalidad = sanitize_text_field($_POST['modalidad']);

        $gclid = sanitize_text_field($_POST['gclid_field']);

        $Mensaje = sanitize_text_field($_POST['Mensaje']);

        //ESPAÑA
        if($pais == '95ef97f0-f1d1-e311-9bfe-d89d6765d360'){
            $internacional = 0;
        }else{
            $internacional = 1;
        }

        $UtmSource = isset($_POST['utm_source']) ? sanitize_text_field($_POST['utm_source']) : null;
        $UtmContent = isset($_POST['utm_content']) ? sanitize_text_field($_POST['utm_content']) : null;
        $UtmMedium = isset($_POST['utm_medium']) ? sanitize_text_field($_POST['utm_medium']) : null;
        $UtmTerm = isset($_POST['utm_term']) ? sanitize_text_field($_POST['utm_term']) : null;
        $UtmPais = isset($_POST['utm_pais']) ? sanitize_text_field($_POST['utm_pais']) : null;
        $UtmCampaign = isset($_POST['utm_campaign']) ? sanitize_text_field($_POST['utm_campaign']) : null;
        $UtmUnidadNegocio = isset($_POST['utm_unidadnegocio']) ? sanitize_text_field($_POST['utm_unidadnegocio']) : null;

        $si = array(
            'RequestType' => '100000002',
            'Owner' => '36C84AD0-EF32-E611-8156-C4346BAD4098',
            'IsInternational' => $internacional,
            'Firstname' => $nombre,
            'Middlename' => $apellido1,
            'Lastname' => $apellido2,
            'Email' => $email,
            'Country' => $pais,
            'Mobilephone' => $prefijo . $telefono,
            'IdStudy' => $campus,
            'Edition' => $modalidad,
            'Campaign' => 'e3a86182-ca33-e611-8152-c4346bad628c',
            'Description' => $Mensaje,
            'DisclaimerAccepted' => 'Si acepto las siguientes clausulas legales: Información básica sobre Protección de Datos (Solicitud de Información) Responsable Fundación Universitaria San Pablo CEU (en adelante, FUSP-CEU). Finalidad Atender la solicitud de información y mantenerle informado sobre iniciativas de su interés. Está prevista la elaboración de perfiles.Legitimación Consentimiento del interesado. Destinatarios   Está prevista la cesión de datos de carácter personal a fundaciones y entidades vinculadas con el CEU (ver información adicional). No están previstas transferencias internacionales de datos. Derechos Acceso, rectificación, limitación del tratamiento y a presentar reclamaciones ante las autoridades de control, así como otros derechos, tal y como se explica en la información adicional. Información adicional. Puede consultar la información adicional y detallada sobre Protección de datos en nuestra página web: http://www.ceu.es/protecciondatossolicitudinformacion La aceptación y envío de la presente solicitud implica la aceptación de todas sus cláusulas.',
            'UtmSource' => $UtmSource,
            'UtmContent' => $UtmContent,
            'UtmMedium' => $UtmMedium,
            'UtmTerm' => $UtmTerm,
            'UtmPais' => $UtmPais,
            'UtmCampaign' => $UtmCampaign,
            'UtmUnidadNegocio' => $UtmUnidadNegocio,
            'UtmGclid' => $gclid,
            "BulkEmail" => 1,
        );

    }

    $si_filtered = array_filter($si);
    $result = '';

    $result = $crm->call("informationrequest", "POST", $si_filtered);

    // wp_mail('eduardo.basabe@buleboo.es', 'Test lead usuario', print_r($si_filtered, true));
    // wp_mail('eduardo.basabe@buleboo.es', 'Test lead crm', print_r($result, true));

    //file_put_contents(get_stylesheet_directory() . '/crm/datos.json', json_encode($si_filtered));

}
add_action('wpcf7_before_send_mail', 'antes_del_correo');