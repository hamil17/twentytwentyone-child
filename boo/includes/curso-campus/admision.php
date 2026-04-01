<?php
// Para verificar si hay términos asociados
if ($tipos_de_estudio[0]) {                   
    // foreach ($tipos_de_estudio as $tipo) {
        // Para obtener el campo repetidor de admisión del tipo de estudio
        if (have_rows('admision', 'tipo_' . $tipos_de_estudio[0]->term_id)) { ?>
            <div class="wp-block-columns alignfull bg-white py-xxxl is-layout-flex wp-container-core-columns-is-layout-9 wp-block-columns-is-layout-flex">
                <div class="wp-block-column is-layout-flow wp-block-column-is-layout-flow">
                    <div class="wp-block-columns alignwide is-layout-flex wp-container-core-columns-is-layout-8 wp-block-columns-is-layout-flex">
                        <div class="wp-block-column is-layout-flow wp-block-column-is-layout-flow">
                            <h3 class="wp-block-heading has-text-align-center"><?php echo __('Admisión', 'CEUFP');?></h3>
                            <div class="wp-block-group gap-lg is-layout-grid wp-container-core-group-is-layout-8 wp-block-group-is-layout-grid d-flex">
                                <?php
                                while (have_rows('admision', 'tipo_' . $tipos_de_estudio[0]->term_id)) {
                                    the_row();
                                    $icono = get_sub_field('icono');
                                    $titular = get_sub_field('titular');
                                    $contenido = get_sub_field('contenido');
                                    ?>
                                    <div class="wp-block-group box p-lg admision">
                                        <div class="wp-block-group__inner-container is-layout-constrained wp-block-group-is-layout-constrained">
                                            <?php
                                                if ($icono) {?>
                                                    <div class="wp-block-image mb-ms">
                                                        <figure class="alignleft size-large">
                                                            <img width="48" height="48" src=" <?php echo esc_url($icono);?>" alt class="wp-image-836" />
                                                        </figure>
                                                    </div>
                                                <?php
                                                }
                                                if ($titular) {?>
                                                    <span class="fz-lg my-ms">
                                                        <strong>
                                                            <?php echo esc_html($titular);?>
                                                        </strong>
                                                    </span>
                                                <?php
                                                }
                                                if ($contenido) {
                                                    echo wp_kses_post($contenido);
                                                } 
                                            ?>
                                        </div>
                                    </div>
                                <?php
                                }?>
                            </div>
                        </div>
                    </div>
                </div>
            </div> 
        <?php    
        } 
    // }                  
} 
?>
