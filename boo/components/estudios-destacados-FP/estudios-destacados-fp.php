<?php
/**
 * Card Block template.
 *
 * @param array $block The block settings and attributes.
 */

// Load values and assign defaults.
$estudios_online        = !empty(get_field( 'estudios_online_destacados' )) ? get_field( 'estudios_online_destacados' ) : '';
$estudios_presenciales  = !empty(get_field( 'estudios_presenciales_destacados' )) ? get_field( 'estudios_presenciales_destacados' ) : '';
$estudios_semipresenciales  = !empty(get_field( 'estudios_semipresenciales_destacados' )) ? get_field( 'estudios_semipresenciales_destacados' ) : '';
$enlace_distributiva  = !empty(get_field( 'enlace_distributiva' )) ? get_field( 'enlace_distributiva' ) : '';

$estudios = [
    'online' => $estudios_online,
    'presencial' => $estudios_presenciales,
    'semipresencial' => $estudios_semipresenciales
];
$estudios_activos = array_filter($estudios, function($valor) {
    return $valor !== '';
});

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
<div class="wp-block-columns alignfull py-xl is-layout-flex wp-container-core-columns-is-layout-4 wp-block-columns-is-layout-flex">
    <div class="wp-block-column is-layout-flow wp-block-column-is-layout-flow">
        <div class="wp-block-columns alignwide pb-lg header-link is-layout-flex wp-container-core-columns-is-layout-2 wp-block-columns-is-layout-flex header-link">
            <div class="wp-block-column is-layout-flow wp-block-column-is-layout-flow">
                <h2 class="wp-block-heading with-arrow fz-h3"><?php _e('Estudios destacados', 'ONECEU'); ?></h2>
            </div>
            <?php if($enlace_distributiva !== ''){ ?>
                <div class="wp-block-column is-vertically-aligned-center is-layout-flow wp-block-column-is-layout-flow">
                    <p class="has-text-align-right"><a href="<?php echo $enlace_distributiva ;?>"><?php _e('Ver todos los estudios', 'ONECEU'); ?></a></p>
                </div>
            <?php } ?>
        </div>
        <div class="wp-block-columns alignwide mb-lg is-layout-flex wp-container-core-columns-is-layout-3 wp-block-columns-is-layout-flex">
            <div class="wp-block-column is-layout-flow wp-block-column-is-layout-flow">
                <div <?php echo esc_attr( $anchor ); ?>class="swiper overflow-hidden <?php echo esc_attr( $class_name ); ?>">
        
                    <?php if (count($estudios_activos) >= 2): ?>
                        <div class="s-submenu">
                            <ul class="__items menu-tabs mb-xl">
                                <?php if (!empty($estudios_activos['online'])): ?>
                                    <li data-id="online" class="item"><span><?php _e('FP Online', 'ONECEU'); ?></span></li>
                                <?php endif; ?>
                                <?php if (!empty($estudios_activos['presencial'])): ?>
                                    <li data-id="presencial" class="item"><span><?php _e('FP Presencial', 'ONECEU'); ?></span></li>
                                <?php endif; ?>
                                <?php if (!empty($estudios_activos['semipresencial'])): ?>
                                    <li data-id="semipresencial" class="item"><span><?php _e('FP Semipresencial', 'ONECEU'); ?></span></li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    <?php
                        if($estudios_online !== '')
                            echo render_estudiosSlider('online', $estudios_online);
                        if($estudios_presenciales !== '')
                            echo render_estudiosSlider('presencial', $estudios_presenciales);
                        if($estudios_semipresenciales !== '')
                            echo render_estudiosSlider('semipresencial', $estudios_semipresenciales);
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>


