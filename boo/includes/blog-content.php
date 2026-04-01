<?php
/**
 * La estructura de clases y el body puedes verla aunque no copiarla al 100% en T:\CEU - San Pablo\38 - INSTITUTO de la FAMILIA\01_WEB\site\wp-content\themes\twentytwentyone-child\boo\includes\blog-content.php
 * Pintar h2 con clases de estilo H2 que pinte el nombre de la category
 * Pintar submenú estático (sin ifs) igual que bloque de actualidad de la home solo Últimas noticias y Madrid. Obviar resto de campus --> \boo\components\actualidad-list-FP\actualidad-list.php
 * Usar render_actualidadBlock('tipo-de-noticia') para pintar las últimas 4 noticias y las últimas 4 noticias de Madrid
 * Hacer una query sacando 6 posts por fecha, para pintar los posts utiliza el render_card_post() mira su funcionamiento y decide si tienes que inicializar todo antes de mandarlo a la función o solo se manda un ID
 * Para la paginación, tienes que utilizar la función paginate_links y en el parámetro total->$tuQuery puedes verlo en T:\CEU - San Pablo\38 - INSTITUTO de la FAMILIA\01_WEB\site\wp-content\themes\twentytwentyone-child\boo\includes\blog-child-content.php
 */
?>

<h2 class="wp-block-heading fz-h3 mb-lg with-arrow">Portada</h2>

<?php
// Definir las categorías
$categorias = [
    'ultimas_noticias' => __('Últimas noticias', 'ONECEU'),
    'fp-madrid' => __('FP Madrid', 'ONECEU'),
    'fp-sevilla' => __('FP Sevilla', 'ONECEU'),
    'fp-valencia' => __('FP C. Valenciana', 'ONECEU'),
];

// Determinar la pestaña activa
$active_tab = isset($_GET['tab']) ? $_GET['tab'] : 'ultimas_noticias';

?>

<div <?php echo esc_attr($anchor); ?> class="s-actualidad-campus mb-xxxl <?php echo esc_attr($class_name); ?>">
    <div class="s-submenu">
        <ul class="__items menu-tabs mb-xl">
            <?php foreach ($categorias as $slug => $label) : ?>
                <?php
                $args_posts = [
                    'post_type'      => 'post',
                    'posts_per_page' => 1, //Para ver si hay algún artículo en la categoría
                    'post_status'    => 'publish',
                ];

                if ($slug !== 'ultimas_noticias') {
                    $args_posts['tax_query'] = [
                        [
                            'taxonomy' => 'category',
                            'field'    => 'slug',
                            'terms'    => $slug,
                        ],
                    ];
                }

                $query_posts = new WP_Query($args_posts);

                // Mostrar la categoría solo si tiene noticias
                if ($query_posts->have_posts()) :
                ?>
                    <li data-id="<?php echo $slug; ?>" class="item"><span><?php echo $label; ?></span></li>
                <?php
                endif;
                wp_reset_postdata();
                endforeach;
            ?>
        </ul>
    </div>

    <?php foreach ($categorias as $slug => $label) : ?>
        <?php
        // Realizar la consulta para obtener los posts según la categoría
        $args_posts = [
            'post_type'      => 'post',
            'posts_per_page' => 4,
            'post_status'    => 'publish',
        ];

        if ($slug !== 'ultimas_noticias') {
            $args_posts['tax_query'] = [
                [
                    'taxonomy' => 'category',
                    'field'    => 'slug',
                    'terms'    => $slug,
                ],
            ];
        }

        $query_posts = new WP_Query($args_posts);

        // Comprobar si hay posts en esta categoría
        if ($query_posts->have_posts()) :
        ?>
            <div id="<?php echo esc_attr($slug); ?>" class="actualidad_wrapper submenu-item posts-grid tab-content">
                <?php while ($query_posts->have_posts()) : $query_posts->the_post(); ?>
                    <?php echo render_card_post(
                        get_the_post_thumbnail_url(),
                        get_the_permalink(),
                        __('Ver Noticia', 'ONECEU'),
                        get_the_category(get_the_ID()),
                        get_the_date("n/j/Y"),
                        get_the_title(),
                        get_field("place"),
                        get_field("hour")
                    ); ?>
                <?php endwhile; ?>
            </div>
        <?php
        endif;

        wp_reset_postdata(); 
        ?>
    <?php endforeach; ?>
</div>


<?php 
//PARTE DE ABAJO

    global $wp_query;
 ?>

<div class="cards-grid">
    <?php 
        if(have_posts( )){
            while(have_posts()){
                the_post();
                $datos_post = [
                    'img' => get_the_post_thumbnail_url(),
                    'link' => get_the_permalink(),
                    'link_text' => "Ver Noticia",
                    'categories' => array_filter(get_the_category(get_the_ID()), function($category) {
                        return $category->term_id !== 104;}),
                    'date' => get_the_date("n/j/Y"),
                    'title' => get_the_title(),
                    'place' => get_field("place"),
                    'hour' => get_field("hour")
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
        }
    ?>
</div>
<div class="custom-pagination">
    <?php
        echo paginate_links( array(
            'base'      => str_replace( 999999999, '%#%', esc_url( get_pagenum_link( 999999999 ) ) ),
            'format'    => '/page/%#%',
            'total'     =>  $wp_query->max_num_pages,
            'current'   => max( 1, get_query_var( 'paged' ) ),
            'prev_text' => '<svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M18.5855 20.531C18.6471 20.608 18.6928 20.6963 18.7202 20.7909C18.7476 20.8856 18.7561 20.9847 18.7452 21.0826C18.7343 21.1805 18.7042 21.2753 18.6566 21.3616C18.6091 21.4479 18.545 21.524 18.468 21.5855C18.3911 21.647 18.3028 21.6928 18.2081 21.7202C18.1135 21.7476 18.0144 21.7561 17.9164 21.7451C17.8185 21.7342 17.7237 21.7041 17.6374 21.6566C17.5511 21.609 17.4751 21.545 17.4135 21.468L18.5855 20.531ZM13.9995 16L13.4135 16.469C13.3072 16.336 13.2492 16.1708 13.2492 16.0005C13.2492 15.8302 13.3072 15.665 13.4135 15.532L13.9995 16ZM17.4135 10.531C17.4743 10.452 17.5503 10.386 17.6369 10.3367C17.7235 10.2874 17.8191 10.2558 17.9181 10.2439C18.017 10.232 18.1174 10.2399 18.2132 10.2672C18.3091 10.2945 18.3986 10.3406 18.4764 10.4029C18.5542 10.4652 18.6189 10.5424 18.6665 10.6299C18.7142 10.7174 18.7439 10.8136 18.754 10.9128C18.764 11.0119 18.7542 11.1121 18.7252 11.2074C18.6961 11.3028 18.6483 11.3914 18.5845 11.468L17.4135 10.531ZM17.4135 21.468L13.4135 16.469L14.5845 15.531L18.5845 20.531L17.4135 21.468ZM13.4135 15.532L17.4135 10.531L18.5855 11.468L14.5855 16.468L13.4135 15.532Z" fill="#212427"/></svg>',
            'next_text' => '<svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M13.4145 11.469C13.3529 11.392 13.3072 11.3037 13.2798 11.2091C13.2524 11.1144 13.2439 11.0153 13.2548 10.9174C13.2657 10.8195 13.2958 10.7247 13.3434 10.6384C13.3909 10.5521 13.455 10.476 13.532 10.4145C13.6089 10.353 13.6972 10.3072 13.7919 10.2798C13.8865 10.2524 13.9856 10.2439 14.0836 10.2549C14.1815 10.2658 14.2763 10.2959 14.3626 10.3434C14.4489 10.391 14.5249 10.455 14.5865 10.532L13.4145 11.469ZM18.0005 16L18.5865 15.531C18.6928 15.664 18.7508 15.8292 18.7508 15.9995C18.7508 16.1698 18.6928 16.335 18.5865 16.468L18.0005 16ZM14.5865 21.469C14.5257 21.548 14.4497 21.614 14.3631 21.6633C14.2765 21.7126 14.1809 21.7442 14.0819 21.7561C13.983 21.768 13.8826 21.7601 13.7868 21.7328C13.6909 21.7055 13.6014 21.6594 13.5236 21.5971C13.4458 21.5348 13.3811 21.4576 13.3335 21.3701C13.2858 21.2826 13.2561 21.1864 13.246 21.0872C13.236 20.9881 13.2458 20.8879 13.2748 20.7926C13.3039 20.6972 13.3517 20.6086 13.4155 20.532L14.5865 21.469ZM14.5865 10.532L18.5865 15.531L17.4155 16.469L13.4155 11.469L14.5865 10.532ZM18.5865 16.468L14.5865 21.469L13.4145 20.532L17.4145 15.532L18.5865 16.468Z" fill="#212427"/></svg>',
        ) );
    ?>

</div>

<?php 
   

?>

<?php
wp_reset_postdata();
?>