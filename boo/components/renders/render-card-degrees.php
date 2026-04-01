<?php
// MAQUETA DE CARD TITULACIONES
function render_card_degrees($id) {
    $title = get_the_title($id);
    $link = get_the_permalink($id);
    // $imagen_card = get_field('imagen_card_degree') ?: '/wp-content/uploads/card-bg-default.jpg';
    $imagen_card = get_field('imagen_card', $id) ? get_field('imagen_card', $id) : '/wp-content/uploads/card-bg-default.jpg';
    $type = get_page_template_slug( $id );

    $tipo_estudio = get_the_terms($id, 'tipo');
    $modalidad = get_the_terms($id, 'modalidad_tax');
    $campus = get_the_terms($id, 'campus_tax');
    $tags = [];
    $extracto = '';

    if($type == 'page-curso-general.php'){
        if (!empty($campus) && !is_wp_error($campus)) {
            $extracto = '<ul class="tags-container bottom-tags">';
            foreach ($campus as $item) {
                if (!empty($item)) {
                    $extracto .= '<li class="tag">' . esc_html($item->name) . '</li>';
                }
            }
            $extracto .= '</ul>';
        }else{
            // if (has_excerpt($id)) {
            //     $extracto = '<p>'. get_the_excerpt($id) .'</p>';
            // } else {
            //     $extracto = '<p>'. wp_trim_words(get_the_content(null, false, $id), 25, '...') .'</p>';
            // }

            if (get_field('extracto_customizado',$id)) {
                $extracto = get_field('extracto_customizado',$id);
            } else {
                $extracto = wp_trim_words(get_the_content(null, false, $id), 25, '...');
            }
        }
    
        if (!empty($tipo_estudio) && !is_wp_error($tipo_estudio)) {
            foreach ($tipo_estudio as $item) {
                if (!empty($item)) {
                    $tags[] = $item;
                }
            }
        }
        if (!empty($modalidad) && !is_wp_error($modalidad)) {
            foreach ($modalidad as $item) {
                if (!empty($item) && $item->name !== 'Presencial mañanas' && $item->name !== 'Presencial tardes') {
                    $tags[] = $item;
                }
            }
        }
    } else{
        // if (has_excerpt($id)) {
        //     $extracto = '<p>'. get_the_excerpt($id) .'</p>';
        // } else {
        //     $extracto = '<p>'. wp_trim_words(get_the_content(null, false, $id), 25, '...') .'</p>';
        // }

        if (get_field('extracto_customizado',$id)) {
            $extracto = '<p>'. get_field('extracto_customizado',$id) .'</p>';
        } else {
            $extracto = '<p>'. wp_trim_words(get_the_content(null, false, $id), 25, '...') .'</p>';
        }
    
        if (!empty($tipo_estudio) && !is_wp_error($tipo_estudio)) {
            foreach ($tipo_estudio as $item) {
                if (!empty($item)) {
                    $tags[] = $item;
                }
            }
        }
        if (!empty($modalidad) && !is_wp_error($modalidad)) {
            foreach ($modalidad as $item) {
                if (!empty($item) && $item->name !== 'Online' && $item->name !== 'Presencial mañanas' && $item->name !== 'Presencial tardes' && $item->name !== 'Semipresencial') {
                    $tags[] = $item;
                }
            }
        }
        if (!empty($campus) && !is_wp_error($campus)) {
            foreach ($campus as $item) {
                if (!empty($item)) {
                    $tags[] = $item;
                }
            }
        }
    }

    

    $familia_profesional = get_the_terms($id, 'familia');

    ob_start();
    ?>
    <div class="card card--gradient card--degrees">
        <a class="card__container" href="<?= $link; ?>">
            <div class="card__img">
                <div class="card__filter"></div>
                <figure>
                    <picture>
                        <?php //echo esc_url($imagen_card['url']); ?>
                        <img src="<?= $imagen_card ?>" width="360px" height="508px" alt="<?= $title ?>">
                    </picture>
                </figure>
            </div>
            <div class="card__content">
                <?php
                if(get_field('icono_familia', $familia_profesional[0])){
                ?>
                    <div class="card__icon">
                        <img src="<?= get_field('icono_familia', $familia_profesional[0]); ?>" alt="<?= $familia_profesional[0]->term_name; ?>">
                    </div>
                <?php } ?>
                <?php
                if (!empty($tags)) {
                    echo '<ul class="tags-container">';
                    foreach ($tags as $tag) {
                        echo '<li class="tag tag--info">' . esc_html($tag->name) . '</li>';
                    }
                    echo '</ul>';
                }
                ?>
                <div class="card__title">
                    <h3 class=""><?= $title; ?></h3>
                </div>
                <div class="card__excerpt">
                    <?= $extracto; ?>
                </div>
                <div class="wp-block-button primary emphasis">
                    <?= get_field('descripcion_corta'); ?>
                    <span>
                        <svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg"><g id=" book-info-1"><g id="Vector"><path d="M9.45638 6.00004C9.45638 5.86743 9.4037 5.74026 9.30993 5.64649C9.21616 5.55272 9.08899 5.50004 8.95638 5.50004C8.82377 5.50004 8.6966 5.55272 8.60283 5.64649C8.50906 5.74026 8.45638 5.86743 8.45638 6.00004H9.45638ZM8.45638 8.00004C8.45638 8.13265 8.50906 8.25983 8.60283 8.35359C8.6966 8.44736 8.82377 8.50004 8.95638 8.50004C9.08899 8.50004 9.21616 8.44736 9.30993 8.35359C9.4037 8.25983 9.45638 8.13265 9.45638 8.00004H8.45638ZM8.45638 6.00004V8.00004H9.45638V6.00004H8.45638ZM5.62305 1.83337H12.2897V0.833374H5.62305V1.83337ZM4.12305 12.6667V3.33337H3.12305V12.6667H4.12305ZM13.7897 3.33337V10.6667H14.7897V3.33337H13.7897ZM12.2897 1.83337C12.6875 1.83337 13.0691 1.99141 13.3504 2.27271C13.6317 2.55402 13.7897 2.93555 13.7897 3.33337H14.7897C14.7897 3.00507 14.725 2.67998 14.5994 2.37667C14.4738 2.07335 14.2896 1.79775 14.0575 1.56561C13.8253 1.33346 13.5497 1.14931 13.2464 1.02368C12.9431 0.898038 12.618 0.833374 12.2897 0.833374V1.83337ZM5.62305 0.833374C4.96001 0.833374 4.32412 1.09677 3.85528 1.56561C3.38644 2.03445 3.12305 2.67033 3.12305 3.33337H4.12305C4.12305 2.93555 4.28108 2.55402 4.56239 2.27271C4.84369 1.99141 5.22522 1.83337 5.62305 1.83337V0.833374ZM5.62305 11.1667H14.2897V10.1667H5.62305V11.1667ZM13.7897 10.6667V12.6667H14.7897V10.6667H13.7897ZM12.2897 14.1667H5.62305V15.1667H12.2897V14.1667ZM5.62305 14.1667C5.42606 14.1667 5.23101 14.1279 5.04902 14.0525C4.86703 13.9771 4.70167 13.8667 4.56239 13.7274C4.4231 13.5881 4.31261 13.4227 4.23723 13.2407C4.16185 13.0587 4.12305 12.8637 4.12305 12.6667H3.12305C3.12305 13.3297 3.38644 13.9656 3.85528 14.4345C4.32412 14.9033 4.96001 15.1667 5.62305 15.1667V14.1667ZM13.7897 12.6667C13.7897 12.8637 13.7509 13.0587 13.6755 13.2407C13.6001 13.4227 13.4897 13.5881 13.3504 13.7274C13.2111 13.8667 13.0457 13.9771 12.8637 14.0525C12.6817 14.1279 12.4867 14.1667 12.2897 14.1667V15.1667C12.618 15.1667 12.9431 15.102 13.2464 14.9764C13.5497 14.8508 13.8253 14.6666 14.0575 14.4345C14.2896 14.2023 14.4738 13.9267 14.5994 13.6234C14.725 13.3201 14.7897 12.995 14.7897 12.6667H13.7897ZM5.62305 10.1667C4.96001 10.1667 4.32412 10.4301 3.85528 10.8989C3.38644 11.3678 3.12305 12.0037 3.12305 12.6667H4.12305C4.12305 12.2689 4.28108 11.8874 4.56239 11.606C4.84369 11.3247 5.22522 11.1667 5.62305 11.1667V10.1667Z" fill="white"/><path d="M9.62305 4.00004C9.62305 4.1319 9.58395 4.26079 9.51069 4.37042C9.43744 4.48005 9.33332 4.5655 9.2115 4.61596C9.08968 4.66642 8.95564 4.67962 8.82632 4.6539C8.697 4.62817 8.57821 4.56468 8.48498 4.47145C8.39174 4.37821 8.32825 4.25942 8.30252 4.1301C8.2768 4.00078 8.29 3.86674 8.34046 3.74492C8.39092 3.6231 8.47637 3.51898 8.586 3.44573C8.69563 3.37247 8.82453 3.33337 8.95638 3.33337C9.13319 3.33337 9.30276 3.40361 9.42778 3.52864C9.55281 3.65366 9.62305 3.82323 9.62305 4.00004Z" fill="white"/></g></g></svg>
                        <?php _e('Más información', 'ONECEU'); ?>
                    </span>
                </div>
            </div>
        </a>
    </div>
    <?php
    $output = ob_get_clean();
    wp_reset_postdata();
    return $output;
}