<?php
// Para verificar si hay términos asociados
if ($campus[0]) { 
    // foreach ($campus as $campus_tax) {
        // Obtener el grupo 'practicas_y_profesores'
        $practicas_y_profesores = get_field('practicas_y_profesorado', 'campus_tax_' . $campus[0]->term_id);
        $texto = $practicas_y_profesores['texto'];
        $imagen = $practicas_y_profesores['imagen'];
        if (!empty($texto) || !empty($imagen)) {
            ?>
            <div class="wp-block-columns alignwide mt-lg pb-lg is-layout-flex wp-container-core-columns-is-layout-6 wp-block-columns-is-layout-flex">
                <div class="wp-block-column is-layout-flow wp-block-column-is-layout-flow">
                    <h2 class="wp-block-heading with-arrow fz-h3 mb-md"><?php echo __('Prácticas', 'CEUFP');?></h2>
                </div>
            </div>
            <div class="wp-block-columns alignwide pb-lg is-layout-flex wp-container-core-columns-is-layout-7 wp-block-columns-is-layout-flex">
                <?php 

                if ($texto) {?>
                    <div class="wp-block-column is-layout-flow wp-block-column-is-layout-flow">
                        <?php echo  wp_kses_post($texto);?>
                    </div>
                <?php
                } 
                if ($imagen) {?>
                    <div class="wp-block-column is-layout-flow wp-block-column-is-layout-flow">
                        <figure class="wp-block-image size-full">
                            <img width="1010" height="759" src="<?php echo esc_url($imagen)?>" alt class="wp-image-3051" sizes="auto, (max-width: 1010px) 100vw, 1010px" />
                        </figure>
                    </div>
                <?php
                }
            ?>
            </div>
        <?php 
        } 
    // }
       
} 
?>
