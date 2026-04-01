<?php
// Para verificar si existe un folleto disponible y que sino no se pinte nada
if ($folleto_del_centro) {
    ?>
        <div class="wp-block-columns alignfull p-none is-layout-flex wp-container-core-columns-is-layout-10 wp-block-columns-is-layout-flex">
            <div class="wp-block-column is-layout-flow wp-block-column-is-layout-flow">
                <div class="wp-block-cover">
                    <span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"> </span>
                    <img width="1440" height="560" class="wp-block-cover__image-background wp-image-3072" alt src="/wp-content/uploads/background-grado.jpg" data-object-fit="cover" srcset="/wp-content/uploads/background-grado.jpg 1440w, /wp-content/uploads/background-grado-768x299.jpg 768w" sizes="auto, (max-width: 1440px) 100vw, 1440px" >
                    <div class="wp-block-cover__inner-container is-layout-constrained wp-block-cover-is-layout-constrained">
                        <p class="has-text-align-center fz-xl mb-xs has-white-color has-text-color has-link-color wp-elements-e19a7d1e2de686cb60df36cf8b5e1e1c">
                            <?php echo __('¿A qué estás esperando?', 'CEUFP');?>
                        </p>
                        <h2 class="wp-block-heading has-text-align-center mb-lg mt-none">
                            <?php echo __('Amplía información con el folleto de ', 'CEUFP') .esc_html($titulo_curso);?>
                        </h2>
                        <div class="wp-block-buttons gap-lg is-content-justification-center is-layout-flex wp-container-core-buttons-is-layout-1 wp-block-buttons-is-layout-flex">
                            <div class="wp-block-button primary emphasis large">
                                <a class="wp-block-button__link wp-element-button" href="<?php echo esc_url($folleto_del_centro); ?>" target="_blank">
                                    <img width="16" height="17" class="wp-image-3070" src="/wp-content/uploads/ico-folder.svg" alt="folleto"> <?php echo __('Folleto del centro ', 'CEUFP');?>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php
} 
?>
