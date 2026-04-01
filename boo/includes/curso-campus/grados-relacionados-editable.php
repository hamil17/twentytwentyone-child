<?php
/**
 * Card Block template.
 *
 * @param array $block The block settings and attributes.
 */

// Load values and assign defaults.
$estudios_relacionados = !empty(get_field( 'estudios_relacionados' )) ? get_field( 'estudios_relacionados' ) : '';

// Support custom "anchor" values.
$anchor = '';
if ( ! empty( $block['anchor'] ) ) {
    $anchor = 'id="' . esc_attr( $block['anchor'] ) . '" ';
}

// Create class attribute allowing for custom "className" and "align" values.
$class_name = 's-sliders-estudios';
if ( ! empty( $block['className'] ) ) {
    $class_name .= ' ' . $block['className'];
}

?>

<div class="grados-relacionados wp-block-columns alignfull py-xxxl bg-white is-layout-flex wp-container-core-columns-is-layout-3 wp-block-columns-is-layout-flex">
    <div class="wp-block-column is-layout-flow wp-block-column-is-layout-flow">
        <div class="wp-block-columns alignwide is-layout-flex wp-container-core-columns-is-layout-1 wp-block-columns-is-layout-flex">
            <div class="wp-block-column is-layout-flow wp-block-column-is-layout-flow">
                <h3 class="wp-block-heading with-arrow fz-h3"><?php echo __('Estudios Relacionados', 'CEUFP');?></h3>
            </div>   
        </div>
        <div class="wp-block-columns alignwide mb-lg is-layout-flex wp-container-core-columns-is-layout-2 wp-block-columns-is-layout-flex">
            <div class="wp-block-column is-layout-flow wp-block-column-is-layout-flow">
                <div class="s-sliders-estudios">
                    <?php
                        if($estudios_relacionados !== '')
                            echo render_estudiosSlider_relacionados($estudios_relacionados);
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>


