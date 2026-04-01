<?php
/**
 * Content banner Block template.
 *
 * @param array $block The block settings and attributes.
 */

// Load values and assign defaults.
$content_banner_img = get_field('content_banner_img');
$content_banner_text = get_field('content_banner_text');
$content_banner_button_2_link = get_field('content_banner_button_2_link');
$content_banner_button_2_text = get_field('content_banner_button_2_text');

// Create class attribute allowing for custom "className" and "align" values.
$class_name = 'content-banner';
if (!empty($block['className'])) {
    $class_name .= ' ' . $block['className'];
}

// Support custom "anchor" values.
$anchor = !empty($block['anchor']) ? 'id="' . esc_attr($block['anchor']) . '"' : '';
?>

<div class="wp-block-columns alignfull <?php echo esc_attr($class_name); ?>" <?php echo $anchor; ?>>
    <?php if (!empty($content_banner_img)) : ?>
        <div class="content-banner__bg">
            <img src="<?php echo esc_url($content_banner_img['url']); ?>" alt="<?php echo esc_attr($content_banner_img['alt']); ?>">
        </div>
    <?php endif; ?>

    <div class="overlay"></div>

    <div class="content-banner__content" style="color: white;">
        <?php if (!empty($content_banner_text)) : ?>
            <?php echo wp_kses_post($content_banner_text); ?>
        <?php endif; ?>

        <?php if (!empty($content_banner_button_2_link) && !empty($content_banner_button_2_text)) : ?>
            <div class="content-banner__buttons">
                <span class="button large primary emphasis">
                    <a href="<?php echo esc_url($content_banner_button_2_link); ?>">
                        <?php echo esc_html($content_banner_button_2_text); ?>
                    </a>
                </span>
            </div>
        <?php endif; ?>
    </div>
</div>
