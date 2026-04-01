<?php
// Obtener ciudades
$ciudades_seleccionadas = get_field('ciudades');

// Para ver si hay ciudades seleccionadas
if ($ciudades_seleccionadas) {
    // Para almacenar los campus seleccionados
    $campus_seleccionados = [];

    foreach ($ciudades_seleccionadas as $ciudad => $valor) {
        if ($valor) {
            $campuses = get_terms([
                'taxonomy'   => 'campus_tax',
                'slug'       => $ciudad, 
                'hide_empty' => false,
            ]);

            // Para filtrar los campus que coincidan con el nombre de la ciudad
            foreach ($campuses as $campus) {
                $campus_seleccionados[] = $campus;
            }
        }
    }

    // El primer campus seleccionado será el predeterminado
    $active_tab = isset($_GET['active']) ? $_GET['active'] : $campus_seleccionados[0]->slug;
    if (($campus_seleccionados)) {
        ?>
        <div class="is-layout-flow wp-block-column-is-layout-flow alignfull">
            <div class="mb-none wp-block-columns alignwide is-layout-flex wp-container-core-columns-is-layout-1 wp-block-columns-is-layout-flex">
                <h3 class="fz-h3 pt-xl wp-block-heading"><?php echo __('Dónde estamos', 'CEUFP'); ?></h3>
            </div>
            <?php
            //Si solo hay una ciudad no se muestra el submenu
            if(count($campus_seleccionados)!==1){ ?>
                <div class="alignwide wp-block-columns mb-none is-layout-flex wp-container-core-columns-is-layout-1 wp-block-columns-is-layout-flex">
                    <div class="s-submenu mt-sm">
                        <ul class="__items menu-tabs">
                            <?php
                            foreach ($campus_seleccionados as $index => $campus) { ?>
                                <li 
                                    data-id="<?php echo esc_attr($campus->slug); ?>" 
                                    class="item <?php echo ($campus->slug === $active_tab) ? 'active' : ''; ?>">
                                    <span><?php echo esc_html($campus->name); ?></span>
                                </li>
                            <?php } ?>
                        </ul>
                    </div>
                </div> 
            <?php
            }
            foreach ($campus_seleccionados as $index => $campus) {
                $iframe_mapa = get_field('enlace_mapa', 'campus_tax_' . $campus->term_id);
                $direccion   = get_field('direccion', 'campus_tax_' . $campus->term_id);
                $enlace_direccion   = get_field('enlace_direccion', 'campus_tax_' . $campus->term_id);
                $telefono    = get_field('telefono_contacto', 'campus_tax_' . $campus->term_id);
                $telefono_opcional = get_field('telefono_contacto_opcional', 'campus_tax_' . $campus->term_id);
                $como_llegar = get_field('como_llegar', 'campus_tax_' . $campus->term_id);

                if ($iframe_mapa || $direccion || $telefono || $como_llegar) {
                    ?>
                    <div 
                        id="<?php echo esc_attr($campus->slug); ?>" 
                        class="wp-block-columns alignwide donde-estamos-content tab-content py-lg is-layout-flex wp-container-core-columns-is-layout-2 wp-block-columns-is-layout-flex active <?php echo ($campus->slug === $active_tab) ? 'active' : ''; ?> <?php echo ($campus->slug === $active_tab) ? 'visible' : ''; ?>" >
                        <?php if ($iframe_mapa) { ?>
                            <div class="wp-block-column is-layout-flow wp-block-column-is-layout-flow" style="flex-basis:60%">
                                <?php echo $iframe_mapa; ?>
                            </div>
                        <?php }  ?>
                            
                        <div class="wp-block-column boxed p-md is-layout-flow wp-block-column-is-layout-flow" style="width: fit-content;"> 
                            <?php 
                            if ($direccion) { ?>
                                <p class="mb-xs"><strong><?php echo __('Dirección', 'CEUFP'); ?></strong></p>
                                <!-- <div class="wp-block-group is-nowrap wp-container-core-group-is-layout-3 wp-block-group-is-layout-flex"> -->
                                    
                                    <div class="wp-block-group is-nowrap is-layout-flex wp-container-core-group-is-layout-2 wp-block-group-is-layout-flex">
                                        <figure class="wp-block-image size-large">
                                            <svg width="16" height="19" viewBox="0 0 16 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M13.5 10.2594C13.5 11.7261 12.6433 13.4687 11.462 14.8681C10.9277 15.5135 10.3052 16.0804 9.61267 16.5521C9.14251 16.9025 8.58415 17.1153 8 17.1667V18.1667C8.77979 18.1173 9.52941 17.847 10.1613 17.3874C10.9352 16.8631 11.631 16.232 12.228 15.5127C13.484 14.0261 14.502 12.0627 14.502 10.2587L13.5 10.2594ZM8 17.1667C7.41601 17.115 6.8579 16.902 6.388 16.5514C5.69549 16.0797 5.07292 15.5128 4.53867 14.8674C3.35667 13.4687 2.5 11.7287 2.5 10.2594H1.5C1.5 12.0627 2.51867 14.0261 3.774 15.5134C4.37103 16.2326 5.06681 16.8638 5.84067 17.3881C6.47209 17.847 7.22097 18.1171 8 18.1667V17.1667ZM2.5 10.2594C2.51075 8.81082 3.09602 7.42573 4.12727 6.40836C5.15851 5.39099 6.5514 4.82453 8 4.8334V3.8334C6.28619 3.82453 4.63895 4.49635 3.42017 5.70125C2.20139 6.90616 1.51075 8.5456 1.5 10.2594H2.5ZM8 4.8334C9.4486 4.82453 10.8415 5.39099 11.8727 6.40836C12.904 7.42573 13.4893 8.81082 13.5 10.2594H14.5C14.4892 8.5456 13.7986 6.90616 12.5798 5.70125C11.3611 4.49635 9.71381 3.82453 8 3.8334V4.8334ZM9.5 10.3334C9.5 10.7312 9.34196 11.1128 9.06066 11.3941C8.77936 11.6754 8.39782 11.8334 8 11.8334V12.8334C8.66304 12.8334 9.29893 12.57 9.76777 12.1012C10.2366 11.6323 10.5 10.9964 10.5 10.3334H9.5ZM8 11.8334C7.60217 11.8334 7.22064 11.6754 6.93934 11.3941C6.65804 11.1128 6.5 10.7312 6.5 10.3334H5.5C5.5 10.9964 5.76339 11.6323 6.23223 12.1012C6.70107 12.57 7.33696 12.8334 8 12.8334V11.8334ZM6.5 10.3334C6.5 9.93558 6.65804 9.55404 6.93934 9.27274C7.22064 8.99144 7.60217 8.8334 8 8.8334V7.8334C7.33696 7.8334 6.70107 8.09679 6.23223 8.56563C5.76339 9.03447 5.5 9.67036 5.5 10.3334H6.5ZM8 8.8334C8.39782 8.8334 8.77936 8.99144 9.06066 9.27274C9.34196 9.55404 9.5 9.93558 9.5 10.3334H10.5C10.5 9.67036 10.2366 9.03447 9.76777 8.56563C9.29893 8.09679 8.66304 7.8334 8 7.8334V8.8334Z" fill="#212427" fill-opacity="0.65"/>
                                            </svg>
                                        </figure>
                                        <p> 
                                            <?php
                                                if ($enlace_direccion) { ?>
                                                    <a class="nolink" href="<?php echo esc_url($enlace_direccion); ?>" target="_blank">
                                                        <?php echo esc_html($direccion); ?>
                                                    </a>
                                            <?php 
                                                } else {
                                                echo esc_html($direccion); 
                                                }
                                            ?> 
                                        </p>
                                    </div>
                                <!-- </div>   -->
                            <?php } ?> 
                            
                            <?php if ($telefono) { ?>
                                <?php
                                    $telefono_filtrado = preg_replace('/[^\d+]/', '', $telefono);
                                    $enlace_telefono = 'tel:' . $telefono_filtrado;
                                ?>
                                <div class="wp-block-group is-nowrap is-layout-flex wp-container-core-group-is-layout-2 wp-block-group-is-layout-flex">
                                    <figure class="wp-block-image size-large">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="14" viewBox="0 0 13 14" fill="none">
                                        <path d="M8.5 9.66667L8.402 10.1567C8.50956 10.1782 8.62122 10.1638 8.71977 10.1156C8.81831 10.0674 8.89827 9.98812 8.94733 9.89L8.5 9.66667ZM3.83333 5L3.61 4.55267C3.51189 4.60173 3.43263 4.68169 3.38444 4.78023C3.33625 4.87878 3.32181 4.99044 3.34333 5.098L3.83333 5ZM12 10.5667V11.6667H13V10.5667H12ZM1.83333 1.5H2.93333V0.5H1.83333V1.5ZM8.5 9.66667C8.598 9.17667 8.598 9.17667 8.59867 9.17667H8.58933L8.544 9.16667C8.50333 9.15667 8.44 9.14067 8.36 9.11667C8.13459 9.0495 7.91331 8.96914 7.69733 8.876C7.01065 8.58617 6.38498 8.16906 5.85333 7.64667L5.14667 8.35333C5.76832 8.96487 6.50008 9.45324 7.30333 9.79267C7.5558 9.9014 7.81447 9.99512 8.078 10.0733C8.17467 10.102 8.25267 10.122 8.308 10.1353L8.37467 10.1507L8.394 10.1547H8.4C8.4 10.1547 8.4 10.1547 8.49867 9.66467L8.5 9.66667ZM5.85333 7.64667C5.33175 7.11503 4.91534 6.48961 4.626 5.80333C4.53307 5.58734 4.45293 5.36607 4.386 5.14067C4.36267 5.06 4.346 4.99733 4.336 4.95667C4.33133 4.936 4.32733 4.92133 4.32533 4.912V4.90267L3.83333 5L3.34333 5.1V5.106L3.34733 5.12533C3.35067 5.14133 3.356 5.16333 3.36267 5.192C3.376 5.24733 3.39667 5.32533 3.42467 5.422C3.50291 5.68551 3.59663 5.94419 3.70533 6.19667C4.04533 7.0001 4.53439 7.73188 5.14667 8.35333L5.85333 7.64667ZM4.05667 5.44667L4.29267 5.32867L3.846 4.43333L3.61 4.55133L4.05667 5.44667ZM5.17533 3.008L4.63267 1.65267L3.704 2.024L4.24667 3.38L5.17533 3.008ZM11.8473 8.86733L10.4913 8.32467L10.12 9.25333L11.476 9.796L11.8473 8.86733ZM8.17067 9.20733L8.05267 9.44333L8.94733 9.89067L9.06533 9.65467L8.17067 9.20733ZM10.4913 8.32467C10.0644 8.15385 9.58884 8.14972 9.15899 8.31309C8.72914 8.47646 8.37638 8.79607 8.17067 9.20733L9.06533 9.654C9.15899 9.46727 9.31938 9.32252 9.5147 9.24844C9.71003 9.17436 9.92606 9.17568 10.12 9.25333L10.4913 8.32467ZM4.29133 5.32933C4.70296 5.12396 5.02234 4.77135 5.18609 4.34147C5.34984 3.91158 5.346 3.43518 5.17533 3.008L4.24667 3.38C4.32432 3.57394 4.32631 3.78997 4.25223 3.9853C4.17815 4.18063 4.0334 4.34101 3.84667 4.43467L4.29133 5.32933ZM2.93333 1.5C3.09995 1.49996 3.26275 1.54986 3.40072 1.64327C3.53868 1.73667 3.64549 1.86929 3.70733 2.024L4.636 1.65267C4.49992 1.31235 4.26497 1.02064 3.96147 0.815171C3.65796 0.609706 3.29984 0.499925 2.93333 0.5V1.5ZM13 10.5667C12.9999 10.2003 12.8901 9.84229 12.6846 9.53892C12.4792 9.23555 12.1875 9.0007 11.8473 8.86467L11.476 9.79333C11.6306 9.85514 11.7631 9.96184 11.8565 10.0997C11.9499 10.2375 11.9999 10.4002 12 10.5667H13ZM11.1667 12.5C8.4703 12.5 5.88437 11.4289 3.97775 9.52225C2.07113 7.61563 1 5.0297 1 2.33333H0C0 5.29492 1.17648 8.1352 3.27064 10.2294C5.3648 12.3235 8.20508 13.5 11.1667 13.5V12.5ZM11.1667 13.5C11.6529 13.5 12.1192 13.3068 12.463 12.963C12.8068 12.6192 13 12.1529 13 11.6667H12C12 11.8877 11.9122 12.0996 11.7559 12.2559C11.5996 12.4122 11.3877 12.5 11.1667 12.5V13.5ZM1 2.33333C1 2.11232 1.0878 1.90036 1.24408 1.74408C1.40036 1.5878 1.61232 1.5 1.83333 1.5V0.5C1.3471 0.5 0.880788 0.693154 0.536971 1.03697C0.193154 1.38079 0 1.8471 0 2.33333H1Z" fill="#212427" fill-opacity="0.65"/>
                                        </svg>
                                    </figure>
                                    <p> 
                                        <a class="nolink" href="<?php echo esc_url($enlace_telefono); ?>" target="_blank">
                                            <?php echo esc_html($telefono); ?>
                                        </a>
                                    </p>
                                </div>
                            <?php } ?>
                            <?php if ($telefono_opcional) { ?>
                                <?php
                                    $telefono_opcional_filtrado = preg_replace('/[^\d+]/', '', $telefono_opcional);
                                    $enlace_telefono_opcional = 'tel:' . $telefono_opcional_filtrado;
                                ?>
                                <div class="wp-block-group is-nowrap is-layout-flex wp-container-core-group-is-layout-2 wp-block-group-is-layout-flex">
                                    <figure class="wp-block-image size-large">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="14" viewBox="0 0 13 14" fill="none">
                                        <path d="M8.5 9.66667L8.402 10.1567C8.50956 10.1782 8.62122 10.1638 8.71977 10.1156C8.81831 10.0674 8.89827 9.98812 8.94733 9.89L8.5 9.66667ZM3.83333 5L3.61 4.55267C3.51189 4.60173 3.43263 4.68169 3.38444 4.78023C3.33625 4.87878 3.32181 4.99044 3.34333 5.098L3.83333 5ZM12 10.5667V11.6667H13V10.5667H12ZM1.83333 1.5H2.93333V0.5H1.83333V1.5ZM8.5 9.66667C8.598 9.17667 8.598 9.17667 8.59867 9.17667H8.58933L8.544 9.16667C8.50333 9.15667 8.44 9.14067 8.36 9.11667C8.13459 9.0495 7.91331 8.96914 7.69733 8.876C7.01065 8.58617 6.38498 8.16906 5.85333 7.64667L5.14667 8.35333C5.76832 8.96487 6.50008 9.45324 7.30333 9.79267C7.5558 9.9014 7.81447 9.99512 8.078 10.0733C8.17467 10.102 8.25267 10.122 8.308 10.1353L8.37467 10.1507L8.394 10.1547H8.4C8.4 10.1547 8.4 10.1547 8.49867 9.66467L8.5 9.66667ZM5.85333 7.64667C5.33175 7.11503 4.91534 6.48961 4.626 5.80333C4.53307 5.58734 4.45293 5.36607 4.386 5.14067C4.36267 5.06 4.346 4.99733 4.336 4.95667C4.33133 4.936 4.32733 4.92133 4.32533 4.912V4.90267L3.83333 5L3.34333 5.1V5.106L3.34733 5.12533C3.35067 5.14133 3.356 5.16333 3.36267 5.192C3.376 5.24733 3.39667 5.32533 3.42467 5.422C3.50291 5.68551 3.59663 5.94419 3.70533 6.19667C4.04533 7.0001 4.53439 7.73188 5.14667 8.35333L5.85333 7.64667ZM4.05667 5.44667L4.29267 5.32867L3.846 4.43333L3.61 4.55133L4.05667 5.44667ZM5.17533 3.008L4.63267 1.65267L3.704 2.024L4.24667 3.38L5.17533 3.008ZM11.8473 8.86733L10.4913 8.32467L10.12 9.25333L11.476 9.796L11.8473 8.86733ZM8.17067 9.20733L8.05267 9.44333L8.94733 9.89067L9.06533 9.65467L8.17067 9.20733ZM10.4913 8.32467C10.0644 8.15385 9.58884 8.14972 9.15899 8.31309C8.72914 8.47646 8.37638 8.79607 8.17067 9.20733L9.06533 9.654C9.15899 9.46727 9.31938 9.32252 9.5147 9.24844C9.71003 9.17436 9.92606 9.17568 10.12 9.25333L10.4913 8.32467ZM4.29133 5.32933C4.70296 5.12396 5.02234 4.77135 5.18609 4.34147C5.34984 3.91158 5.346 3.43518 5.17533 3.008L4.24667 3.38C4.32432 3.57394 4.32631 3.78997 4.25223 3.9853C4.17815 4.18063 4.0334 4.34101 3.84667 4.43467L4.29133 5.32933ZM2.93333 1.5C3.09995 1.49996 3.26275 1.54986 3.40072 1.64327C3.53868 1.73667 3.64549 1.86929 3.70733 2.024L4.636 1.65267C4.49992 1.31235 4.26497 1.02064 3.96147 0.815171C3.65796 0.609706 3.29984 0.499925 2.93333 0.5V1.5ZM13 10.5667C12.9999 10.2003 12.8901 9.84229 12.6846 9.53892C12.4792 9.23555 12.1875 9.0007 11.8473 8.86467L11.476 9.79333C11.6306 9.85514 11.7631 9.96184 11.8565 10.0997C11.9499 10.2375 11.9999 10.4002 12 10.5667H13ZM11.1667 12.5C8.4703 12.5 5.88437 11.4289 3.97775 9.52225C2.07113 7.61563 1 5.0297 1 2.33333H0C0 5.29492 1.17648 8.1352 3.27064 10.2294C5.3648 12.3235 8.20508 13.5 11.1667 13.5V12.5ZM11.1667 13.5C11.6529 13.5 12.1192 13.3068 12.463 12.963C12.8068 12.6192 13 12.1529 13 11.6667H12C12 11.8877 11.9122 12.0996 11.7559 12.2559C11.5996 12.4122 11.3877 12.5 11.1667 12.5V13.5ZM1 2.33333C1 2.11232 1.0878 1.90036 1.24408 1.74408C1.40036 1.5878 1.61232 1.5 1.83333 1.5V0.5C1.3471 0.5 0.880788 0.693154 0.536971 1.03697C0.193154 1.38079 0 1.8471 0 2.33333H1Z" fill="#212427" fill-opacity="0.65"/>
                                        </svg>
                                    </figure>
                                    <p> 
                                        <a class="nolink" href="<?php echo esc_url($enlace_telefono_opcional); ?>" target="_blank">
                                            <?php echo esc_html($telefono_opcional); ?>
                                        </a>
                                    </p>
                                </div>
                            <?php } ?>

                            <?php if ($como_llegar) { ?>
                                <hr class="wp-block-separator has-alpha-channel-opacity">
                                
                                    <p class="mb-xs"><strong><?php echo __('Cómo llegar', 'CEUFP'); ?></strong> </p>
                                    <?php echo $como_llegar; ?>     
                            <?php } ?>
                        </div>
                    </div>
                <?php } ?>
            <?php } ?> 
        </div>
    <?php
    }
}
?>
