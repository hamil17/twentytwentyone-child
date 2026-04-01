<?php
/**
 * Card Block template.
 *
 * @param array $block The block settings and attributes.
 */

// Load values and assign defaults.
$informacion_curso_full = !empty(get_field_object( 'informacion', get_queried_object_id() )) ? get_field_object( 'informacion', get_queried_object_id() ) : array();
$informacion_curso_value = !empty($informacion_curso_full) ? $informacion_curso_full['value'] : array();
$informacion_curso_index = !empty($informacion_curso_full) ? $informacion_curso_full['sub_fields'] : array();

// print_r($informacion_curso['sub_fields']);
// Support custom "anchor" values.
$anchor = '';
if ( ! empty( $block['anchor'] ) ) {
    $anchor = 'id="' . esc_attr( $block['anchor'] ) . '" ';
}

// Create class attribute allowing for custom "className" and "align" values.
$class_name = 's-informacion-curso';
if ( ! empty( $block['className'] ) ) {
    $class_name .= ' ' . $block['className'];
}

?>

<div <?php echo esc_attr( $anchor ); ?>class="<?php echo esc_attr( $class_name ); ?>">
    <?php
        foreach ($informacion_curso_index as $index) {
            if($informacion_curso_value[$index['name']]){
            ?>
                <div class="item">
                    <figure>
                        <img src="/wp-content/uploads/<?php echo $index['name'] ;?>.svg" alt="icono <?php echo $index['label'] ;?>">
                    </figure>
                    <p class="label"><?php echo $index['label'] ;?></p>
                    <p class="value"><?php echo $informacion_curso_value[$index['name']] ;?></p>
                </div>
            <?php
            }
        }
    ?>  
</div>

<?php
$calendario_academico = get_field('calendario_academico', get_queried_object_id()); 
if ($calendario_academico) {
    ?>
    <div class="wp-block-button emphasis large">
        <a class="wp-block-button__link wp-element-button" href="<?php echo esc_url($calendario_academico); ?>" target="_blank">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
            <path d="M4.66667 4.83337H6.66667C6.79928 4.83337 6.92645 4.88605 7.02022 4.97982C7.11399 5.07359 7.16667 5.20077 7.16667 5.33337C7.16667 5.46598 7.11399 5.59316 7.02022 5.68693C6.92645 5.7807 6.79928 5.83337 6.66667 5.83337H4.66667C4.09203 5.83337 3.54093 6.06165 3.1346 6.46798C2.72827 6.8743 2.5 7.42541 2.5 8.00004C2.5 8.57468 2.72827 9.12578 3.1346 9.53211C3.54093 9.93843 4.09203 10.1667 4.66667 10.1667H6.66667C6.79928 10.1667 6.92645 10.2194 7.02022 10.3132C7.11399 10.4069 7.16667 10.5341 7.16667 10.6667C7.16667 10.7993 7.11399 10.9265 7.02022 11.0203C6.92645 11.114 6.79928 11.1667 6.66667 11.1667H4.66667C3.82681 11.1667 3.02136 10.8331 2.4275 10.2392C1.83363 9.64535 1.5 8.83989 1.5 8.00004C1.5 7.16019 1.83363 6.35473 2.4275 5.76087C3.02136 5.167 3.82681 4.83337 4.66667 4.83337Z" fill="#D64300"/>
            <path d="M9.33333 4.83337H11.3333C12.1732 4.83337 12.9786 5.167 13.5725 5.76087C14.1664 6.35473 14.5 7.16019 14.5 8.00004C14.5 8.83989 14.1664 9.64535 13.5725 10.2392C12.9786 10.8331 12.1732 11.1667 11.3333 11.1667H9.33333C9.20073 11.1667 9.07355 11.114 8.97978 11.0203C8.88601 10.9265 8.83333 10.7993 8.83333 10.6667C8.83333 10.5341 8.88601 10.4069 8.97978 10.3132C9.07355 10.2194 9.20073 10.1667 9.33333 10.1667H11.3333C11.908 10.1667 12.4591 9.93843 12.8654 9.53211C13.2717 9.12578 13.5 8.57468 13.5 8.00004C13.5 7.42541 13.2717 6.8743 12.8654 6.46798C12.4591 6.06165 11.908 5.83337 11.3333 5.83337H9.33333C9.20073 5.83337 9.07355 5.7807 8.97978 5.68693C8.88601 5.59316 8.83333 5.46598 8.83333 5.33337C8.83333 5.20077 8.88601 5.07359 8.97978 4.97982C9.07355 4.88605 9.20073 4.83337 9.33333 4.83337Z" fill="#D64300"/>
            <path d="M6 7.50004H10C10.1326 7.50004 10.2598 7.55272 10.3536 7.64649C10.4473 7.74026 10.5 7.86743 10.5 8.00004C10.5 8.13265 10.4473 8.25983 10.3536 8.35359C10.2598 8.44736 10.1326 8.50004 10 8.50004H6C5.86739 8.50004 5.74021 8.44736 5.64645 8.35359C5.55268 8.25983 5.5 8.13265 5.5 8.00004C5.5 7.86743 5.55268 7.74026 5.64645 7.64649C5.74021 7.55272 5.86739 7.50004 6 7.50004Z" fill="#D64300"/>
        </svg><?php echo __('Calendario Académico', 'CEUFP');?>
        </a>
    </div>
    <?php
}