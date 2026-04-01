<?php
/**
 * Actualidad List Block template.
 *
 * @param array $block The block settings and attributes.
 */


// Load values and assign defaults.
$centros_fp = !empty(get_field( 'centros_fp' )) ? get_field( 'centros_fp' ) : array();

// Support custom "anchor" values.
$anchor = '';
if ( ! empty( $block['anchor'] ) ) {
    $anchor = 'id="' . esc_attr( $block['anchor'] ) . '" ';
}

// Create class attribute allowing for custom "className" and "align" values.
$class_name = '';
if ( ! empty( $block['className'] ) ) {
    $class_name .= ' ' . $block['className'];
}

// Get 4 recent posts
$args_recent_posts = array(
    'post_type'      => 'post',
    'posts_per_page' => 4,
    'post_status'    => 'publish',
);
$query_recent_posts = new WP_Query($args_recent_posts);

//Submenu categorys
?>
<div <?php echo esc_attr( $anchor ); ?> class="s-actualidad-campus <?php echo esc_attr( $class_name ); ?>">
    <?php 
    // Contamos cuántos campos están seleccionados
    $selected_fields = 0;
    foreach ($centros_fp as $key => $value) {
        if ($value) {
            $selected_fields++;
        }
    }
    
    // Si hay más de un campo seleccionado, mostramos el submenú
    if ($selected_fields > 1) { ?>
        <div class="s-submenu">
            <ul class="__items menu-tabs mb-lg">
                <?php if($centros_fp['ultimas_noticias']): ?>
                    <li data-id="ultimas_noticias" class="item"><span><?php _e('Últimas noticias', 'ONECEU'); ?></span></li>
                <?php endif; ?>
                <?php if($centros_fp['fp_madrid']): ?>
                    <li data-id="fp-madrid" class="item"><span><?php _e('FP Madrid', 'ONECEU'); ?></span></li>
                <?php endif; ?>
                <?php if($centros_fp['fp_sevilla']): ?>
                    <li data-id="fp-sevilla" class="item"><span><?php _e('FP Sevilla', 'ONECEU'); ?></span></li>
                <?php endif; ?>
                <?php if($centros_fp['fp_valencia']): ?>
                    <li data-id="fp-valencia" class="item"><span><?php _e('FP C. Valenciana', 'ONECEU'); ?></span></li>
                <?php endif; ?>
                <?php if($centros_fp['fp_castellon']): ?>
                    <li data-id="fp-castellon" class="item"><span><?php _e('FP Castellón', 'ONECEU'); ?></span></li>
                <?php endif; ?>
            </ul>
        </div>
    <?php }

    // Mostrar los bloques de contenido según los campos seleccionados
    if($centros_fp['ultimas_noticias']){
        echo render_actualidadBlock('ultimas_noticias');
    }
    if($centros_fp['fp_madrid']){
        echo render_actualidadBlock('fp-madrid');
    }
    if($centros_fp['fp_sevilla']){
        echo render_actualidadBlock('fp-sevilla');
    }
    if($centros_fp['fp_valencia']){
        echo render_actualidadBlock('fp-valencia');
    }
    if($centros_fp['fp_castellon']){
        echo render_actualidadBlock('fp-castellon');
    }
    ?>
</div>

