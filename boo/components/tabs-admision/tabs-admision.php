<?php

// Support custom "anchor" values.
$anchor = '';
if ( ! empty( $block['anchor'] ) ) {
    $anchor = 'id="' . esc_attr( $block['anchor'] ) . '" ';
}

// Create class attribute allowing for custom "className" and "align" values.
$class_name = 's-submenu wp-block-columns pl-xl';
if ( ! empty( $block['className'] ) ) {
    $class_name .= ' ' . $block['className'];
} 

if( have_rows('tabs_admision') ): ?>
    <div <?php echo esc_attr( $anchor ); ?> class="<?php echo esc_attr( $class_name ); ?>">
        <ul class="__items menu-tabs">
            <?php
            while( have_rows('tabs_admision') ) : the_row(); 
                $nombre_tab = get_sub_field('nombre_tab'); 
                $id_container = get_sub_field('id_container');
                $active_tab = isset($_GET['active']) ? $_GET['active'] : '';
            ?>
                <li data-id="<?php echo $id_container; ?>" class="item <?php echo ($id_container === $active_tab) ? 'active' : ''; ?>" >
                    <span>
                        <?php echo esc_html($nombre_tab); ?>  
                    </span>
                </li>
            <?php
            endwhile; ?>
        </ul>
    </div>
<?php endif; ?>
