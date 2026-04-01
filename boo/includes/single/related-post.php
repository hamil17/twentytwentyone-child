<?php 
//Primero tengo que obtener el id del post actual para luego poder excluirlo
$post_id = get_the_ID(); 

//Para obtener el id de la categoría del post
$categoria_actual = wp_get_post_categories($post_id, ['fields' => 'ids']); 

//El id de la categoria blog
$categoria_blog_id = get_cat_ID('blog');

//Si el post actual tiene la categoría blog la quito
if (($key = array_search($categoria_blog_id, $categoria_actual)) !== false) {
    unset($categoria_actual[$key]);
}


if ($categoria_actual) {
    $args = array(
        'post_type'      => 'post',
        'posts_per_page' => 2, 
        'orderby'        => 'rand', 
        'post__not_in'   => [$post_id], // Para exluir el post actual
        'category__in'   => $categoria_actual, // Para incluir solo la actual
    );

    $query_post_relacionados = new WP_Query($args);

    //Si hay noticias relacionadas me las pinta
    if ($query_post_relacionados->have_posts()) {
       
        echo '<h4 class="wp-block-heading with-arrow fz-h4 mb-lg">' . __('Artículos Relacionados', 'ONECEU') . '</h4>';
        echo '<div class="cards-grid-dos-col">';

        while ($query_post_relacionados->have_posts()) {
            
            $query_post_relacionados->the_post();

            $datos_post = [
                'img'        => get_the_post_thumbnail_url(),
                'link'       => get_the_permalink(),
                'link_text'  => "Ver Noticia",
                'categories' => array_filter(get_the_category(get_the_ID()), function($category) {
                    return $category->term_id !== 104; // Excluir categoría de blog
                }),
                'date'       => get_the_date("n/j/Y"),
                'title'      => get_the_title(),
                'place'      => get_field("place"),
                'hour'       => get_field("hour"),
            ];

            echo render_card_post(
                $datos_post['img'],
                $datos_post['link'],
                $datos_post['link_text'], 
                $datos_post['categories'], 
                $datos_post['date'], 
                $datos_post['title'], 
                $datos_post['place'], 
                $datos_post['hour']
            );
            
        }
        
        echo '</div>';
    }

    wp_reset_postdata();
}

?>