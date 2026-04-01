<?php

function guardar_ultima_titulacion() {
    $objeto = get_queried_object();

    if($_GET['test'] == 'test'){
        echo "<pre>";
        print_r($objeto);
        echo "</pre>";
    }
    
    if (is_page()) {
        $plantilla = get_page_template_slug($objeto->ID);

        if ($plantilla === 'page-curso-campus.php' || $plantilla === 'page-curso-general.php') {
            $_SESSION['ultima_titulacion'] = $objeto->ID;
        }
    }
}
add_action('wp_head', 'guardar_ultima_titulacion');

function obtener_contenido_titulacion($post_id) {

    $html = '';

    // Imagen destacada
    if (get_field('imagen_menu', $post_id)) {
        $html .= '<img class="last-new__img" src="' . get_field('imagen_menu', $post_id) . '" alt="destacada">';
    }else{
        $html .= '<img class="last-new__img" src="/wp-content/uploads/last-viewcard-bg-default.jpg" alt="destacada">';
    }

    // Título
    $html .= '<p class="last-new__title">' . get_the_title($post_id) . '</p>';

    // Extracto o contenido
    // if (has_excerpt($post_id)) {
    //     $html .= '<p class="last-new__text">' . get_the_excerpt($post_id) . '</p>';
    // } else {
    //     $html .= '<p class="last-new__text">' . wp_trim_words(get_post_field('post_content', $post_id), 20, '...') . '</p>';
    // }

    if (get_field('extracto_customizado',$post_id)) {
        $html .= '<p class="last-new__text">' . get_field('extracto_customizado',$post_id) . '</p>';
    } else {
        $html .= '<p class="last-new__text">' . wp_trim_words(get_post_field('post_content', $post_id), 20, '...') . '</p>';
    }

    // Botón de acceso
    $html .= '<div class="wp-block-button link">';
        $html .= '<span> Acceder';
            $html .= '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">';
                $html .= '<g id="arrow-right">';
                    $html .= '<path id="Vector" d="M14.53 16.5302C14.3878 16.6626 14.1998 16.7348 14.0055 16.7313C13.8112 16.7279 13.6258 16.6492 13.4884 16.5118C13.351 16.3744 13.2723 16.189 13.2688 15.9947C13.2654 15.8004 13.3375 15.6123 13.47 15.4702L14.53 16.5302ZM18 12.0002L18.53 11.4702C18.5997 11.5398 18.655 11.6225 18.6927 11.7135C18.7304 11.8046 18.7498 11.9021 18.7498 12.0007C18.7498 12.0992 18.7304 12.1968 18.6927 12.2878C18.655 12.3788 18.5997 12.4615 18.53 12.5312L18 12.0002ZM13.47 8.53015C13.3963 8.46149 13.3372 8.37869 13.2962 8.28669C13.2552 8.19469 13.2332 8.09538 13.2314 7.99468C13.2296 7.89397 13.2482 7.79394 13.2859 7.70056C13.3236 7.60717 13.3797 7.52233 13.451 7.45112C13.5222 7.3799 13.607 7.32375 13.7004 7.28603C13.7938 7.24831 13.8938 7.22978 13.9945 7.23156C14.0952 7.23334 14.1945 7.25538 14.2865 7.29637C14.3785 7.33736 14.4613 7.39647 14.53 7.47015L13.47 8.53015ZM6 12.7502C5.80109 12.7502 5.61032 12.6711 5.46967 12.5305C5.32902 12.3898 5.25 12.1991 5.25 12.0002C5.25 11.8012 5.32902 11.6105 5.46967 11.4698C5.61032 11.3292 5.80109 11.2502 6 11.2502V12.7502ZM13.47 15.4702L17.47 11.4702L18.53 12.5312L14.53 16.5302L13.47 15.4702ZM17.47 12.5312L13.47 8.53115L14.53 7.47015L18.53 11.4702L17.47 12.5312ZM18 12.7502H6V11.2502H18V12.7502Z" fill="#007EA8"/>';
                $html .= '</g>';
            $html .= '</svg>';
        $html .= '</span>';
    $html .= '</div>';

    return $html;
}

function ultima_titulacion() {

    $html = '';
    
    if (isset($_SESSION['ultima_titulacion'])) {

        $ultima_pagina = get_post($_SESSION['ultima_titulacion']);

        $html .= '<div class="last-new">';
            $html .= '<a href="' . get_the_permalink($ultima_pagina->ID) . '">';
                $html .= '<p class="last-new__date"><img src="/wp-content/uploads/clock-circle.svg"><span>Última titulación vista</span></p>';
                $html .= obtener_contenido_titulacion($ultima_pagina->ID);
            $html .= '</a>';
        $html .= '</div>';

    } else {
        
        $args = array(
            'post_type'      => 'page',
            'posts_per_page' => 1,
            'meta_query'     => array(
                array(
                    'key'     => 'destacada', // Nombre del custom field
                    'value'   => true,
                    'compare' => '='
                )
            ),
            'post_template'  => array('page-curso-campus.php', 'page-curso-general.php')
        );
        $query = new WP_Query($args);

        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();

                $html .= '<div class="last-new-menu">';
                    $html .= '<a href="' . get_the_permalink(get_the_ID()) . '">';
                        $html .= '<p><span>Titulación destacada</span></p>';
                        $html .= obtener_contenido_titulacion(get_the_ID());
                    $html .= '</a>';
                $html .= '</div>';
            }
            wp_reset_postdata();
        } else {
            $html .= '<p>No se encontraron titulaciones destacadas.</p>';
        }
    }

    return $html;
}

add_shortcode('ultima-titulacion', 'ultima_titulacion');