
<?php 
    $term_id = 104; //ID DE LA CATEGORIA BLOG
    $selected_posts = get_field('sidebar-post', 'category_' . $term_id);
    //Para comprobar si hay alguno seleccionado
    if ($selected_posts) {
        $output = '<div>';
            $output .= '<p class="fz-h5 mb-lg">' . __('Lo más leído', 'ONECEU') . '</p>';
            $output .= '<ul>';
                //Recorrer los post para poder obtener datos y pintarlos
                foreach ($selected_posts as $post_id) {
                    $output .= "<li>";
                        $output .= "<a href='" . get_permalink($post_id) . "'>";
                            $output .= get_the_title($post_id);
                        $output .= "</a>";
                    $output .= "</li>";
                }
            $output .= "</ul>";
        $output .= '</div>';
        wp_reset_postdata();
        echo $output;
    }
?>