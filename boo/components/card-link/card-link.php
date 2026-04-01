<?php
/**
 * Card Block template.
 *
 * @param array $block The block settings and attributes.
 */

// Load values and assign defaults.
$imagen_card_link       = get_field( 'imagen_card_link' );
$titulo_card_link       = get_field( 'titulo_card_link' );

$enlaces_card_link = get_field ('enlaces_card_link');
// Support custom "anchor" values.
$anchor = '';
if ( ! empty( $block['anchor'] ) ) {
    $anchor = 'id="' . esc_attr( $block['anchor'] ) . '" ';
}

// Create class attribute allowing for custom "className" and "align" values.
$class_name = 'card card--links';
if ( ! empty( $block['className'] ) ) {
    $class_name .= ' ' . $block['className'];
}

?>

<div <?php echo esc_attr( $anchor ); ?>class="<?php echo esc_attr( $class_name ); ?>">
            <div class="card__container">
                <?php if($imagen_card_link['url'] != ''){ ?>
                    <figure class="card__img">
                        <img src="<?php echo esc_url($imagen_card_link['url']); ?>" alt="<?php echo $imagen_card_link['alt']; ?>">
                    </figure>
                <?php } ?>
                    <div class="card__content">
                        <?php if($titulo_card_link != ''){?>
                            <div class="card__title"><?php echo $titulo_card_link; ?></div>
                        <?php }; ?>
                        <div class="card__links">
                                <?php
                                if( have_rows('enlaces_card_links') ):
                                    while ( have_rows('enlaces_card_links') ) : the_row();
                                        $enlace_card_link       = get_sub_field( 'enlace_card_link' );
                                        $texto_enlace_card_link = get_sub_field( 'texto_enlace_card_link' );?>
                                            <a href="<?php echo $enlace_card_link; ?>">
                                                <?php if($enlace_card_link !== '' && $texto_enlace_card_link !== ''){ ?>
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M17 16.7501L14 16.7501C13.8011 16.7501 13.6103 16.6711 13.4697 16.5305C13.329 16.3898 13.25 16.199 13.25 16.0001C13.25 15.8012 13.329 15.6104 13.4697 15.4698C13.6103 15.3291 13.8011 15.2501 14 15.2501L17 15.2501C17.862 15.2501 18.6886 14.9077 19.2981 14.2982C19.9076 13.6887 20.25 12.8621 20.25 12.0001C20.25 11.1382 19.9076 10.3115 19.2981 9.70203C18.6886 9.09253 17.862 8.75012 17 8.75012L14 8.75012C13.8011 8.75012 13.6103 8.67111 13.4697 8.53045C13.329 8.3898 13.25 8.19904 13.25 8.00012C13.25 7.80121 13.329 7.61045 13.4697 7.46979C13.6103 7.32914 13.8011 7.25012 14 7.25012L17 7.25012C18.2598 7.25012 19.468 7.75057 20.3588 8.64137C21.2496 9.53216 21.75 10.7403 21.75 12.0001C21.75 13.2599 21.2496 14.4681 20.3588 15.3589C19.468 16.2497 18.2598 16.7501 17 16.7501Z" fill="#007EA8"/><path d="M10 16.7501L7 16.7501C5.74022 16.7501 4.53204 16.2497 3.64124 15.3589C2.75044 14.4681 2.25 13.2599 2.25 12.0001C2.25 10.7403 2.75044 9.53216 3.64124 8.64137C4.53204 7.75057 5.74022 7.25012 7 7.25012L10 7.25012C10.1989 7.25012 10.3897 7.32914 10.5303 7.46979C10.671 7.61045 10.75 7.80121 10.75 8.00012C10.75 8.19904 10.671 8.3898 10.5303 8.53045C10.3897 8.67111 10.1989 8.75012 10 8.75012L7 8.75012C6.13805 8.75012 5.31139 9.09253 4.7019 9.70203C4.09241 10.3115 3.75 11.1382 3.75 12.0001C3.75 12.8621 4.09241 13.6887 4.7019 14.2982C5.3114 14.9077 6.13805 15.2501 7 15.2501L10 15.2501C10.1989 15.2501 10.3897 15.3291 10.5303 15.4698C10.671 15.6104 10.75 15.8012 10.75 16.0001C10.75 16.199 10.671 16.3898 10.5303 16.5305C10.3897 16.6711 10.1989 16.7501 10 16.7501Z" fill="#007EA8"/><path d="M15 12.7501L9 12.7501C8.80109 12.7501 8.61032 12.6711 8.46967 12.5305C8.32902 12.3898 8.25 12.199 8.25 12.0001C8.25 11.8012 8.32902 11.6104 8.46967 11.4698C8.61032 11.3291 8.80109 11.2501 9 11.2501L15 11.2501C15.1989 11.2501 15.3897 11.3291 15.5303 11.4698C15.671 11.6104 15.75 11.8012 15.75 12.0001C15.75 12.199 15.671 12.3898 15.5303 12.5305C15.3897 12.6711 15.1989 12.7501 15 12.7501Z" fill="#007EA8"/></svg>
                                                        <span><?php echo $texto_enlace_card_link; ?></span>
                                                <?php } ?>
                                            </a>
                                    <?php 
                                    endwhile;
                                else :
        
                                endif;
                                ?>
                        </div>    
                    </div>
            </div>
</div>