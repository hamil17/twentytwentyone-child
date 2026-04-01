<?php

function resultados_predictivos_search(){

    $nonce = sanitize_text_field( $_POST['nonce_resultados-search'] );

    // if ( ! wp_verify_nonce( $nonce, 'nonce-resultados-search' ) ) {
    //     die ( 'Busted!');
    // }

	$args = array(
		'posts_per_page' => -1, 
        's' => esc_attr($_POST['keyword']),
        'post_type' => 'page',
        'meta_key'       => 'orden',
        'orderby'        => array(
            'meta_value_num' => 'ASC',
            'title'          => 'ASC',
        ),
        'meta_query' => array(
            array(
                'key'     => '_wp_page_template',
                'value'   => array('page-curso-campus.php', 'page-curso-general.php'),
                'compare' => 'IN',
            ),
        ),
	);

	if(empty($_POST['keyword'])){
		$args = array();
	}

    $query_resultados = new WP_Query( $args );

	if ( $query_resultados->have_posts() ) {

		$numero_resultados = $query_resultados->found_posts;
		$contador = 1;

        while ($query_resultados->have_posts()) {
			$query_resultados->the_post();

			global $post;

			if($contador < 6){
				echo "<div class='resultado-header'>";
					echo "<a href='".get_the_permalink()."'>";
						echo "<p class='titulo'>".get_the_title()."</p>";
                        
                        echo '<div class="tags-container">';

                            $tipos = get_the_terms($post->ID, 'tipo');

                            $campuses = get_terms(array(
                                'taxonomy'   => 'campus_tax',
                                'object_ids' => $post->ID,
                                'exclude'    => array(145,192),
                            ));

                            $modalidades = get_terms(array(
                                'taxonomy'   => 'modalidad_tax',
                                'object_ids' => $post->ID,
                            ));

                            if (!empty($tipos) && !is_wp_error($tipos)) {
                                $tipo = reset($tipos)->name;
                                echo '<p class="tag tag--info">' . esc_html($tipo) . '</p>';
                            }
                            if (!empty($campuses) && !is_wp_error($campuses)) {
                                foreach($campuses as $campus){
                                    echo '<p class="tag tag--info">' . esc_html($campus->name) . '</p>';
                                }
                            }
                            if (!empty($modalidades) && !is_wp_error($modalidades)) {
                                foreach ($modalidades as $modalidad) {
                                    echo '<p class="tag tag--info">' . esc_html($modalidad->name) . '</p>';
                                }
                            }

                        echo '</div>';

					echo "</a>";
				echo "</div>";
			}
			$contador++;
        }

		if($numero_resultados > 5){
			echo '<div class="wp-block-button link">';
                echo '<a href="#"> Ver todos';
                    echo '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">';
                        echo '<g id="arrow-right">';
                            echo '<path id="Vector" d="M14.53 16.5302C14.3878 16.6626 14.1998 16.7348 14.0055 16.7313C13.8112 16.7279 13.6258 16.6492 13.4884 16.5118C13.351 16.3744 13.2723 16.189 13.2688 15.9947C13.2654 15.8004 13.3375 15.6123 13.47 15.4702L14.53 16.5302ZM18 12.0002L18.53 11.4702C18.5997 11.5398 18.655 11.6225 18.6927 11.7135C18.7304 11.8046 18.7498 11.9021 18.7498 12.0007C18.7498 12.0992 18.7304 12.1968 18.6927 12.2878C18.655 12.3788 18.5997 12.4615 18.53 12.5312L18 12.0002ZM13.47 8.53015C13.3963 8.46149 13.3372 8.37869 13.2962 8.28669C13.2552 8.19469 13.2332 8.09538 13.2314 7.99468C13.2296 7.89397 13.2482 7.79394 13.2859 7.70056C13.3236 7.60717 13.3797 7.52233 13.451 7.45112C13.5222 7.3799 13.607 7.32375 13.7004 7.28603C13.7938 7.24831 13.8938 7.22978 13.9945 7.23156C14.0952 7.23334 14.1945 7.25538 14.2865 7.29637C14.3785 7.33736 14.4613 7.39647 14.53 7.47015L13.47 8.53015ZM6 12.7502C5.80109 12.7502 5.61032 12.6711 5.46967 12.5305C5.32902 12.3898 5.25 12.1991 5.25 12.0002C5.25 11.8012 5.32902 11.6105 5.46967 11.4698C5.61032 11.3292 5.80109 11.2502 6 11.2502V12.7502ZM13.47 15.4702L17.47 11.4702L18.53 12.5312L14.53 16.5302L13.47 15.4702ZM17.47 12.5312L13.47 8.53115L14.53 7.47015L18.53 11.4702L17.47 12.5312ZM18 12.7502H6V11.2502H18V12.7502Z" fill="#007EA8"/>';
                        echo '</g>';
                    echo '</svg>';
                echo '</a>';
            echo '</div>';
		}
    }

	wp_reset_postdata();
    wp_die();
}
add_action( 'wp_ajax_nopriv_resultados-predictivos-search', 'resultados_predictivos_search' );
add_action( 'wp_ajax_resultados-predictivos-search', 'resultados_predictivos_search' );