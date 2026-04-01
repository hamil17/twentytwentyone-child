<?php
    if (!function_exists('render_actualidadBlock')) {
        function render_actualidadBlock( $id){
            // Generar HTML de la tarjeta
            ob_start();
            if($id == "ultimas_noticias"){
                $args_recent_posts = array(
                    'post_type'      => 'post',
                    'posts_per_page' => 4,
                    'post_status'    => 'publish'
                );
            }else{
                $args_recent_posts = array(
                    'post_type'      => 'post',
                    'posts_per_page' => 4,
                    'post_status'    => 'publish',
                    'tax_query'      => array(
                        array(
                            'taxonomy' => 'category',
                            'field'    => 'slug',
                            'terms'    => $id
                        )
                    )
                );
                
            }
            $query_recent_posts = new WP_Query($args_recent_posts);
            ?>
            <div id="<?= $id ?>" class="actualidad_wrapper submenu-item posts-grid tab-content">
                <?php while ($query_recent_posts->have_posts()) : $query_recent_posts->the_post(); 
                    global $post;

                    $img = get_the_post_thumbnail_url($post);
                    $link = get_the_permalink($post);
                    $link_text = "Ver Noticia";
                    $categories = array_filter(get_the_category($post->ID), function($category) {
                        return $category->term_id !== 104;
                    });
                    $date = get_the_date("n/j/Y", $post->ID);;
                    $title = get_the_title($post);
                    $place = get_field("place", $post); 
                    $hour = get_field("hour", $post);


                    echo render_card_post($img, $link, $link_text, $categories, $date, $title, $place, $hour);
                endwhile; ?>
            </div>
            <?php
            wp_reset_postdata();
            return ob_get_clean();
        }
    }
?>