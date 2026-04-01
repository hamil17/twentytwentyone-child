<?php
// Para obtener el ID del curso actual
$curso_actual_id = get_the_ID();

// Para acceder al tipo de estudios uso el slug de tipo de estudios y el id del curso actual
$campus = get_the_terms($curso_actual_id, 'campus_tax');

// Para verificar si hay términos asociados
if ($campus) {
    foreach ($campus as $campus_tax) {
        // Obtener el grupo 'practicas_y_profesores'
        $practicas_y_profesores = get_field('practicas_y_profesorado', 'campus_tax_' . $campus_tax->term_id);

        // Verificar si el grupo existe
        if ($practicas_y_profesores) {
            $texto = $practicas_y_profesores['texto'];
            $imagen = $practicas_y_profesores['imagen'];

            if ($texto) {
                echo '<div class="wp-block-column is-layout-flow wp-block-column-is-layout-flow">';
                echo  wp_kses_post($texto);
                echo '</div>';
            } 
            if ($imagen) {
                echo '<div class="wp-block-column is-layout-flow wp-block-column-is-layout-flow">';
                echo '<figure class="wp-block-image size-full">';
                echo '<img loading="lazy" decoding="async" width="1010" height="759" src="' . esc_url($imagen) . '" alt class="wp-image-3051" sizes="auto, (max-width: 1010px) 100vw, 1010px" />';
                echo '</figure>';
                echo '</div>';
            } 
        } 
    }
} 
?>
