<?php
/**
 * Main Slider Block template.
 *
 * @param array $block The block settings and attributes.
 */

// Support custom "anchor" values.
$anchor = '';
if ( ! empty( $block['anchor'] ) ) {
    $anchor = 'id="' . esc_attr( $block['anchor'] ) . '" ';
}

// Create class attribute allowing for custom "className" and "align" values.
$class_name = 'main-slider';
if ( ! empty( $block['className'] ) ) {
    $class_name .= ' ' . $block['className'];
} 

if( have_rows('slides') ): ?>
    <div <?php echo esc_attr( $anchor ); ?> class="<?php echo esc_attr( $class_name ); ?>">
        <div class="swiper">
            <div class="swiper-wrapper">
                
            <?php
            $slide = 1;
            while( have_rows('slides') ) : the_row(); 
                $imagen_slide = get_sub_field('imagen_slide'); 
                $imagen_mobile_slide = get_sub_field('imagen_mobile_slide'); 
                $titulo_slide = get_sub_field('titulo_slide'); 
                $texto_slide = get_sub_field('texto_slide'); 
                $texto_inferior_slide = get_sub_field('texto_inferior_slide'); 
                $enlace_slide = get_sub_field('enlace_slide');
                $enlace_externo_slide = get_sub_field('enlace_externo_slide');
                if ( get_sub_field('enlace_externo_slide') ) {
                    $enlace_target = 'target="_blank"';
                } else {
                    $enlace_target = '';
                }
                ?>
                
                <div class="swiper-slide swiper-slide-<?php echo $slide ?>">
                    <?php if ( $enlace_slide ): ?>
                        <a href="<?php echo $enlace_slide;?>" <?php echo $enlace_target; ?>>
                    <?php endif; ?>
                            <div class="swiper-slide__img">
                                <div class="swiper-slide__filter"></div>
                                <figure>
                                    <picture>
                                        <?php if(get_sub_field('imagen_mobile_slide')): ?>
                                            <source srcset="<?php echo esc_url( $imagen_mobile_slide['url'] ); ?>" media="(max-width: 781px)">
                                        <?php endif; ?>
                                        <source srcset="<?php echo esc_url( $imagen_slide['url'] ); ?>" media="(min-width: 782px)">
                                        <img src="<?php echo esc_url( $imagen_slide['url'] ); ?>" alt="slide-<?php echo $slide ?>">
                                    </picture>
                                </figure>
                            </div>
                            <?php if ( $titulo_slide || $texto_slide || $texto_inferior_slide ): ?>
                                <div class="swiper-slide__content">
                                    <?php if ( $titulo_slide ): ?>
                                        <div class="swiper-slide__title">
                                            <?php echo $titulo_slide; ?>
                                        </div>
                                    <?php endif; ?>
                                    <?php if ( $texto_slide ): ?>
                                        <div class="swiper-slide__text">
                                            <p><?php echo $texto_slide; ?></p>
                                        </div>
                                    <?php endif; ?>
                                    <?php if ( $texto_inferior_slide ): ?>
                                        <div class="swiper-slide__small-text">
                                            <p><?php echo $texto_inferior_slide; ?></p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                    <?php if ( $enlace_slide ): ?>
                        </a>
                    <?php endif; ?>
                </div>
            <?php 
            $slide++;
            endwhile; ?>
            
            </div>
            <div class="main_slider__pagination"></div>
        </div>
    </div>
<?php endif; ?>