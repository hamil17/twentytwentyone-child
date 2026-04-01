<?php
/**
 * Hero Banner Block template.
 *
 * @param array $block The block settings and attributes.
 */

// Create class attribute allowing for custom "className" and "align" values.
$class_name = 'hero-banner' . (!empty($block['className']) ? ' ' . $block['className'] : '');
// Support custom "anchor" values.
$anchor = !empty($block['anchor']) ? 'id="' . esc_attr($block['anchor']) . '" ' : '';


// Load values and assign defaults.
$imagen_hero = get_field('imagen_hero');
$titulo_hero = get_field('titulo_hero') ?: '';
$parrafo_hero = get_field('parrafo_hero') ?: '';
$parrafo_hero_arriba = get_field('parrafo_hero_arriba');
$hero_banner_xl = get_field('hero_banner_xl') ? ' ' . $class_name . '--xl' : '';
$imagen_hero_mobile = get_field('imagen_hero_mobile');

$default_hero = '/wp-content/uploads/hero-banner-bg-default.jpg'; 
$default_hero_mobile = '/wp-content/uploads/mobile-hero-hero-banner-bg-default.jpg';

$imagen_hero = $imagen_hero ?: ['url' => $default_hero, 'alt' => 'Imagen por defecto'];
$imagen_hero_mobile = $imagen_hero_mobile ?: ['url' => $default_hero_mobile, 'alt' => 'Imagen por defecto'];

// Get the current post ID
$post_id = get_the_ID();

// Get categories and tags.
$categories = get_the_terms($post_id, 'category');
$tags = get_the_terms($post_id, 'post_tag');

$tipo_estudio = get_the_terms($post_id, 'tipo'); 
$modalidad = get_the_terms($post_id, 'modalidad_tax');

?>


<div <?php echo $anchor; ?>class="<?php echo esc_attr($class_name . $hero_banner_xl); ?>">

    <?php include __DIR__ . "../../../functions/breadcrumbs.php"; ?>

    <figure class="hero-banner__img">
        <?php if ($imagen_hero) : ?>
        <picture>
            <?php if ($imagen_hero_mobile) : ?>
                <source srcset="<?php echo esc_url( $imagen_hero_mobile['url'] ); ?>" media="(max-width: 781px)">
            <?php endif; ?>
            <source srcset="<?php echo esc_url( $imagen_hero['url'] ); ?>" media="(min-width: 782px)">
            <img src="<?php echo esc_url($imagen_hero['url']); ?>" alt="<?php echo esc_attr($imagen_hero['alt']); ?>" width="1903" height="300">
        </picture>
        <?php endif; ?>
    </figure>

    <div class="hero-banner__content">
        <div class="hero-banner__texts">
            <?php
            if ($tipo_estudio || $modalidad) : ?>
                <ul class="tags-container">
                    <?php 
                    // Mostrar Tipo de Estudio como tag si existe
                    if ($tipo_estudio) {
                        foreach ($tipo_estudio as $tipo) {
                            echo '<li class="tag tag--info">' . esc_html($tipo->name) . '</li>';
                        }
                    }

                    // Mostrar Modalidad como tag si existe
                    if ($modalidad && !is_wp_error($modalidad)) {
                        foreach ($modalidad as $mod) {
                            if ($mod->slug != 'presencial-mananas' && $mod->slug != 'presencial-tardes') {
                                echo '<li class="tag tag--info">' . esc_html($mod->name) . '</li>';
                            }
                        }
                    }
                    ?>
                </ul>
            <?php endif;

            $valid_categories = !empty($categories) && !is_wp_error($categories) ? array_filter($categories, fn($category) => $category->parent != 0) : [];
            $valid_tags = !empty($tags) && !is_wp_error($tags) ? $tags : [];

            if (!empty($valid_categories) || !empty($valid_tags)) : ?>
                <ul class="tags-container">
                    <?php 
                    foreach ($valid_categories as $category) {
                        echo '<li class="tag">' . esc_html($category->name) . '</li>';
                    }
                    foreach ($valid_tags as $tag) {
                        echo '<li class="tag">' . esc_html($tag->name) . '</li>';
                    }
                    ?>
                </ul>
            <?php endif;

            if ($parrafo_hero_arriba) : ?>
                <div class="hero-banner__text"><?php echo $parrafo_hero; ?></div>
                <h1 class="hero-banner__title"><?php echo esc_html($titulo_hero); ?></h1>
            <?php else : ?>
                <h1 class="hero-banner__title"><?php echo esc_html($titulo_hero); ?></h1>
                <div class="hero-banner__text"><?php echo $parrafo_hero; ?></div>
            <?php endif; ?>
        </div>
    </div>
</div>