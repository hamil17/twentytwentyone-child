<?php
/**
 * Content Data Block template for displaying campuses.
 *
 * @param array $block The block settings and attributes.
 */

$ciudad_seleccionada = get_field('contacto');
$campus_term = get_term_by('slug', $ciudad_seleccionada, 'campus_tax');

if ($campus_term) {
    $nombre = $campus_term->name;
    $telefono = get_field('telefono_contacto', 'campus_tax_' . $campus_term->term_id);
    $telefono_opcional = get_field('telefono_opcional', 'campus_tax_' . $campus_term->term_id);
    $email = get_field('email', 'campus_tax_' . $campus_term->term_id);
    $whatsapp = get_field('whatsapp', 'campus_tax_' . $campus_term->term_id);
?>

    <h3 class="wp-block-heading fz-h4 with-arrow mb-ms mt-xxl"><?php echo __('Campus', 'ONECEU');?>  <?php echo $nombre; ?></h3>

    <div class="wp-block-group boxed boxed--divided">
        <div class="wp-block-group__inner-container is-layout-constrained wp-block-group-is-layout-constrained">
            
            <?php if($telefono) { 
                $enlace_telefono = 'tel:' . str_replace(' ', '', $telefono);
            ?>
                <p><?php echo __('Teléfono: ', 'ONECEU'); ?><a class="nolink" href="<?php echo esc_url($enlace_telefono); ?>" target="_blank"><?php echo esc_html($telefono); ?></a></p>
            <?php } ?>
            <?php if($telefono_opcional) { 
                $enlace_telefono_opcional = 'tel:' . str_replace(' ', '', $telefono_opcional);
            ?>
                <p><?php echo __('Teléfono: ', 'ONECEU'); ?><a class="nolink" href="<?php echo esc_url($enlace_telefono_opcional); ?>" target="_blank"><?php echo esc_html($telefono_opcional); ?></a></p>
            <?php } ?>
            <?php if($whatsapp) { ?>
                <p><?php echo __('WhatsApp:', 'ONECEU'); ?> +34 <?php  echo esc_html($whatsapp); ?></p>
            <?php } ?>
            <?php if($email) { ?>
                <p>
                    <?php echo __('Email:', 'ONECEU'); ?> 
                    <a href="mailto:<?php echo esc_attr($email); ?>">
                    <?php  echo esc_html($email); ?>
                    </a>
                </p>
            <?php } ?>
            
        </div>
    </div>
      
<?php 
} 
?>
