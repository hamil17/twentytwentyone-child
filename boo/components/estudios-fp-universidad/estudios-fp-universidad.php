<?php
/**
 * Card Block template.
 *
 * @param array $block The block settings and attributes.
 */

// Load values and assign defaults.
$estudios_fp_universidad= !empty(get_field( 'estudios_fp_universidad' )) ? get_field( 'estudios_fp_universidad' ) : '';

// $estudios_online        = !empty(get_field( 'estudios_online_destacados' )) ? get_field( 'estudios_online_destacados' ) : '';


// Support custom "anchor" values.
$anchor = '';
if ( ! empty( $block['anchor'] ) ) {
    $anchor = 'id="' . esc_attr( $block['anchor'] ) . '" ';
}

// Create class attribute allowing for custom "className" and "align" values.
$class_name = 's-fp-universidad';
if ( ! empty( $block['className'] ) ) {
    $class_name .= ' ' . $block['className'];
}

?>
 <?php if($estudios_fp_universidad !== ''){?>
<div <?php echo esc_attr( $anchor ); ?>class="overflow-hidden <?php echo esc_attr( $class_name ); ?>">
                <div class="cards-grid">
                    <?php foreach( $estudios_fp_universidad as $post ): ?>
                        
                            <?= render_card_degrees($post); ?>
                       
                    <?php endforeach; wp_reset_postdata();?>
                </div>
               
</div>

<?php
}
?>