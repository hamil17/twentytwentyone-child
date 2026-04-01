<?php

//convertir las utms que llegan en la url en campos hidden de los form.
function parametros_sesion(){
    if(!session_id()){
    	session_start();
  	}
    
    $params = ['utm_campaign', 'utm_source', 'utm_medium', 'utm_content', 'utm_term', 'utm_pais', 'utm_unidadnegocio'];
    foreach ($params as $param) {
        if (isset($_GET[$param])) {
            
            $value = $_GET[$param];

            // Guardar en sesión
            $_SESSION[$param] = $value;

            // Guardar en cookie (90 días)
            setcookie($param, $value, time() + (90 * 24 * 60 * 60), "/");
        }
    }
}
add_action('init', 'parametros_sesion', 10);

add_filter('wpcf7_form_elements', function ($form) {

    $contact_form = WPCF7_ContactForm::get_current();
    $form_title = $contact_form->title();

    $params = ['utm_campaign', 'utm_source', 'utm_medium', 'utm_content', 'utm_term', 'utm_pais', 'utm_unidadnegocio'];
    $hidden_fields = '';

    foreach ($params as $param) {
        
        $value = '';

        // Prioridad: $_GET > $_COOKIE > $_SESSION > vacío
        if (isset($_GET[$param])) {
            $value = $_GET[$param];
        } elseif (isset($_COOKIE[$param])) {
            $value = $_COOKIE[$param];
        } elseif (isset($_SESSION[$param])) {
            $value = $_SESSION[$param];
        }

        if ($value !== '') {
            $hidden_fields .= '<input type="hidden" name="'.esc_attr($param).'" value="'.esc_attr($value).'">';
        }
    }

    // Añadir los campos ocultos al final del formulario
    $form .= $hidden_fields;
    return $form;
});


//que los campos hidden salgan en el csv exportado por el contact form db
add_filter('cfdb7_remove_underscore_data', '__return_false');