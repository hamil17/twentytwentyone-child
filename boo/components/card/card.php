<?php
/**
 * Card Block template.
 *
 * @param array $block The block settings and attributes.
 */

// Load values and assign defaults.
$imagen_card       = !empty(get_field( 'imagen_card' )) ? get_field( 'imagen_card' ) : '';
$titulo_card       = !empty(get_field( 'titulo_card' )) ? get_field( 'titulo_card' ) : '';
$fecha_card        = !empty(get_field( 'fecha_card' )) ? get_field( 'fecha_card' ) : '';
$enlace_card       = !empty(get_field( 'enlace_card' )) ? get_field( 'enlace_card' ) : '';
$texto_enlace_card = !empty(get_field( 'texto_enlace_card' )) ? get_field( 'texto_enlace_card' ) : '';

// Support custom "anchor" values.
$anchor = '';
if ( ! empty( $block['anchor'] ) ) {
    $anchor = 'id="' . esc_attr( $block['anchor'] ) . '" ';
}

// Create class attribute allowing for custom "className" and "align" values.
$class_name = 'card';
if ( ! empty( $block['className'] ) ) {
    $class_name .= ' ' . $block['className'];
}

?>

<div <?php echo esc_attr( $anchor ); ?>class="<?php echo esc_attr( $class_name ); ?>">
    <?php if($enlace_card !== ''){ ?>
        <a href="<?php echo $enlace_card; ?>">
        <?php } ?>
            <div class="card__container">
                <?php if($imagen_card !== ''){ ?>
                    <figure class="card__img">
                        <img src="<?php echo esc_url($imagen_card['url']); ?>" alt="<?php echo $imagen_card['alt']; ?>">
                    </figure>
                <?php } ?>
                <div class="card__content">
                    <?php if($fecha_card !== ''){ ?>
                        <p class="fecha"><?php echo $fecha_card; ?></p>
                    <?php } ?>
                    <div class=""><?php echo $titulo_card; ?></div>
                    <?php if($enlace_card !== '' && $texto_enlace_card !== ''){ ?>
                        <div class="card__link">
                            <span><?php echo $texto_enlace_card; ?></span>
                            <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14.53 17.0317C14.3878 17.1642 14.1998 17.2363 14.0055 17.2329C13.8112 17.2294 13.6258 17.1507 13.4884 17.0133C13.351 16.8759 13.2723 16.6905 13.2688 16.4962C13.2654 16.3019 13.3375 16.1139 13.47 15.9717L14.53 17.0317ZM18 12.5017L18.53 11.9717C18.5997 12.0413 18.655 12.124 18.6927 12.2151C18.7304 12.3061 18.7498 12.4036 18.7498 12.5022C18.7498 12.6007 18.7304 12.6983 18.6927 12.7893C18.655 12.8803 18.5997 12.963 18.53 13.0327L18 12.5017ZM13.47 9.03168C13.3375 8.8895 13.2654 8.70146 13.2688 8.50716C13.2723 8.31286 13.351 8.12747 13.4884 7.99006C13.6258 7.85264 13.8112 7.77393 14.0055 7.7705C14.1998 7.76707 14.3878 7.8392 14.53 7.97168L13.47 9.03168ZM6 13.2517C5.80109 13.2517 5.61032 13.1727 5.46967 13.032C5.32902 12.8914 5.25 12.7006 5.25 12.5017C5.25 12.3028 5.32902 12.112 5.46967 11.9713C5.61032 11.8307 5.80109 11.7517 6 11.7517L6 13.2517ZM13.47 15.9717L17.47 11.9717L18.53 13.0327L14.53 17.0317L13.47 15.9717ZM17.47 13.0327L13.47 9.03268L14.53 7.97168L18.53 11.9717L17.47 13.0327ZM18 13.2517L6 13.2517L6 11.7517L18 11.7517L18 13.2517Z" fill="#007EA8"/></svg>
                        </div>
                    <?php } ?>
                </div>
            </div>
    <?php if($enlace_card){ ?>
        </a>
    <?php } ?>
</div>