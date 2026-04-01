<?php
/**
 * Video Banner Block template.
 *
 * @param array $block The block settings and attributes.
 */


// Support custom "anchor" values.
$anchor = '';
if ( ! empty( $block['anchor'] ) ) {
    $anchor = 'id="' . esc_attr( $block['anchor'] ) . '" ';
}

// Create class attribute allowing for custom "className" and "align" values.
$class_name = 'video-banner';
if ( ! empty( $block['className'] ) ) {
    $class_name .= ' ' . $block['className'];
}

// Load values and assign defaults.
$imagen_video       = !empty(get_field( 'imagen_video' )) ? get_field( 'imagen_video' ) : '';
$titulo_video       = !empty(get_field( 'titulo_video' )) ? get_field( 'titulo_video' ) : '';
$id_video           = !empty(get_field( 'id_video' )) ? get_field( 'id_video' ) : '';

?>

<div <?php echo esc_attr( $anchor ); ?>class="<?php echo esc_attr( $class_name ); ?>" data-video-src="https://www.youtube.com/embed/<?= $id_video; ?>">
    <div class="video-banner__item">
        <div class="video-banner__preview">
            <figure class="video-banner__img">
                <div class="video-banner__filter"></div>
                <?php if ( is_array($imagen_video) && !empty($imagen_video['url']) ) : ?>
                    <img src="<?php echo esc_url($imagen_video['url']); ?>" alt="<?php echo esc_attr($imagen_video['alt'] ?? ''); ?>">
                <?php endif; ?>
            </figure>
            <div class="video-banner__content">
                <div class="video-banner__text with-arrow with-arrow--white with-arrow--large">
                    <?= $titulo_video; ?>
                </div>
                <div class="video-banner__play">
                    <svg width="100" height="101" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="play-player"><g id="Vector"><path d="M44.6973 34.7155L66.0253 50.2233C66.1261 50.2946 66.2083 50.389 66.265 50.4986C66.3217 50.6082 66.3514 50.7298 66.3514 50.8532C66.3514 50.9766 66.3217 51.0982 66.265 51.2078C66.2083 51.3174 66.1261 51.4118 66.0253 51.4831L44.6973 67.0007C44.5803 67.0848 44.4425 67.1349 44.2989 67.1457C44.1554 67.1565 44.0116 67.1275 43.8834 67.0619C43.7552 66.9963 43.6476 66.8966 43.5724 66.7739C43.4972 66.6511 43.4573 66.5099 43.457 66.366V35.3502C43.4566 35.2059 43.496 35.0644 43.5711 34.9412C43.6462 34.8179 43.7539 34.7179 43.8823 34.6522C44.0108 34.5865 44.1549 34.5576 44.2987 34.5687C44.4426 34.5799 44.5805 34.6307 44.6973 34.7155Z" fill="white"/><path fill-rule="evenodd" clip-rule="evenodd" d="M6.25 50.8811C6.25 26.7209 25.8398 7.1311 50 7.1311C74.1601 7.1311 93.75 26.7209 93.75 50.8811C93.75 75.0413 74.1601 94.6311 50 94.6311C25.8398 94.6311 6.25 75.0413 6.25 50.8811ZM13.6719 50.8811C13.6719 70.9397 29.9414 87.2092 50 87.2092C70.0586 87.2092 86.3281 70.9397 86.3281 50.8811C86.3281 30.8225 70.0586 14.553 50 14.553C29.9414 14.553 13.6719 30.8225 13.6719 50.8811Z" fill="white"/></g></g></svg>
                </div>  
            </div>
        </div>
        <div class="video-banner__container">
            <iframe width="100%" height="100%" src="" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
        </div>
    </div>
</div>