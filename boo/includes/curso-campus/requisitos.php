<?php
if (($tipos_de_estudio[0])) { 
    // foreach ($tipos_de_estudio as $tipo) {
        if (have_rows('requisitos', 'tipo_' . $tipos_de_estudio[0]->term_id)) {?>                 
            <div class="wp-block-columns alignfull bg-white py-xxxl is-layout-flex wp-container-core-columns-is-layout-5 wp-block-columns-is-layout-flex requisitos-acceso">
                <div class="wp-block-column is-layout-flow wp-block-column-is-layout-flow">
                    <div class="wp-block-columns alignwide is-layout-flex wp-container-core-columns-is-layout-4 wp-block-columns-is-layout-flex">
                        <div class="wp-block-column is-layout-flow wp-block-column-is-layout-flow">
                            <h3 class="wp-block-heading has-text-align-center"><?php echo __('Requisitos de Acceso', 'CEUFP');?></h3>
                            <div class="wp-block-group boxed boxed--divided">
                                <div class="wp-block-group__inner-container is-layout-constrained wp-block-group-is-layout-constrained">
                                    <?php while (have_rows('requisitos', 'tipo_' . $tipos_de_estudio[0]->term_id)) {
                                        the_row();
                                        $imagen = '/wp-content/uploads/tick.svg';
                                        $requisito = get_sub_field('requisito');
                                        ?>
                                        <p class="p-spacing">
                                            <?php
                                            if ($imagen) {?>
                                                <img width="24" height="25" src=" <?php echo esc_url($imagen);?>" class="wp-image-3028" />
                                            <?php
                                            }
                                            if ($requisito) {
                                                echo esc_html($requisito);     
                                            }
                                            ?>
                                        </p>
                                    <?php } ?>
                                </div>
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
