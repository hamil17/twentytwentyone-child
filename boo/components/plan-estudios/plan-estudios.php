<?php
    /**
     * Content Data Block template.
     *
     * @param array $block The block settings and attributes.
     */


    // Support custom "anchor" values.
    $anchor = '';
    if ( ! empty( $block['anchor'] ) ) {
        $anchor = 'id="' . esc_attr( $block['anchor'] ) . '" ';
    }

    // Create class attribute allowing for custom "className" and "align" values.
    $class_name = 'plan-estudios';
    if ( ! empty( $block['className'] ) ) {
        $class_name .= ' ' . $block['className'];
    }
        // Load values and assign defaults.
        ?>
                <div class=" wp-block-columns alignwide <?php echo esc_attr( $class_name ); ?>" <?php echo esc_attr( $anchor ); ?>>
                    <div class="wp-block-column">
                        <div>
                            <div class="plan-estudios__container">
                                    <div class="s-submenu">
                                        <ul class="__items menu-tabs mb-xl">
                                            <?php
                                                if( have_rows('plan_estudios_curso') ):
                                                    $curso_index = 1; // Inicializamos el índice
                                                    while ( have_rows('plan_estudios_curso') ) : the_row();
                                                    ?>
                                                        <li data-id="curso-<?php echo $curso_index; ?>" class="item"><span><?php echo $curso_index; ?>º Curso </span></li>
                                                    <?php
                                                    $curso_index++; // Incrementamos el índice
                                                    endwhile;
                                                endif;
                                            ?>
                                        </ul>
                                    </div>
                                    <?php
                                        if( have_rows('plan_estudios_curso') ):
                                            $curso_index = 1; // Reiniciamos el índice para los contenidos
                                            while ( have_rows('plan_estudios_curso') ) : the_row();
                                                ?>
                                                    <div id="curso-<?php echo $curso_index; ?>" class="submenu-item tab-content">
                                                        <table>
                                                            <tr>
                                                                <th><?php _e('Materia', 'ONECEU');?></th>
                                                                <?php 
                                                                $horas = get_field('plan_estudios_tipo_horas');
                                                                $primeraHora = get_sub_field('plan_estudios_tabs')[0]['plan_estudios_horas'];
                                                                if($primeraHora){
                                                                    if ($horas) {
                                                                        echo "<th>".__('Horas / Total', 'ONECEU')."</th>";
                                                                    } else {
                                                                        echo "<th>".__('Horas / Semana', 'ONECEU')."</th>";
                                                                    }
                                                                }
                                                                
                                                                ?>
                                                            </tr>
                                                <?php
                                                if( have_rows('plan_estudios_tabs') ):
                                                    while ( have_rows('plan_estudios_tabs') ) : the_row();
                                                        $materia = get_sub_field('plan_estudios_materia');
                                                        $horas = get_sub_field('plan_estudios_horas', false);
                                                        ?>
                                                                <tr>
                                                                    <td><?php echo $materia; ?></td>
                                                                    <td><?php echo $horas; ?></td>
                                                                </tr>
                                                        <?php
                                                    endwhile;
                                                endif;
                                                ?>
                                                        </table>
                                                    </div>
                                                <?php
                                                $curso_index++; // Incrementamos el índice
                                            endwhile;
                                        endif;
                                    ?>
                            </div>
                        </div>
                    </div>
                </div>
        <?php
?>



