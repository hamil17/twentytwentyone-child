<?php
/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package WordPress
 * @subpackage Twenty_Twenty_One
 * @since Twenty Twenty-One 1.0
 */

?>
<?php

// Get the current post ID
$post_id = get_the_ID();

// Load values and assign defaults.
$imagen_hero = "/wp-content/uploads/hero-banner-bg-default.jpg";
$titulo_hero = get_the_title($post_id);
$date_hero = get_the_date("j/n/Y", $post_id);


// Get categories and tags.
$post_categories = get_the_terms($post_id, 'category');

// Get child categories of category ID 17
$parent_category_id = 17;
$child_categories = get_terms(array(
    'taxonomy'   => 'category',
    'parent'     => $parent_category_id,
    'hide_empty' => true,
));

?>

<article id="post-<?php the_ID(); ?>" <?php post_class('entry-content'); ?>>

    <div class="hero-banner">
        <?php include __DIR__ . "../../../boo/functions/breadcrumbs.php"; ?>

        <figure class="hero-banner__img">
            <?php if ($imagen_hero) : ?>
                <img src="<?= $imagen_hero; ?>" alt="<?= $titulo_hero; ?>">
            <?php endif; ?>
        </figure>

        <div class="hero-banner__content">
            <div class="hero-banner__texts">
                <?php
                $valid_categories = !empty($post_categories) && !is_wp_error($post_categories) ? array_filter($post_categories, fn($category) => $category->parent != 0) : [];

                if (!empty($valid_categories)) : ?>
                    <ul class="tags-container">
                        <?php 
                        foreach ($valid_categories as $category) {
                            echo '<li class="tag tag--info">' . esc_html($category->name) . '</li>';
                        }
                        ?>
                    </ul>
                <?php endif; ?>
                <h1 class="hero-banner__title"><?= $titulo_hero; ?></h1>
                <div class="hero-banner__text"><p><?= $date_hero; ?> | CEU</p></div>
            </div>
        </div>
    </div>
    <div class="content-container wp-block-columns alignwide single-gap gap-lg">
        <div class="entry-content">
            <?php
            the_content();
            ?>

            <div class="share-post" >
                <?php 
                    include __DIR__ . '../../../boo/includes/single/share-post.php'; 
                ?>
            </div>
        

            <aside class="wp-block-column is-layout-flow wp-block-column-is-layout-flow">
                <?php 
                    include __DIR__ . '../../../boo/includes/single/related-post.php'; 
                ?>
            </aside>

            <div class="single-banner alignwide mt-xl">
                <?php 
                    include __DIR__ . '../../../boo/includes/single/more-info.php'; 
                ?>
            </div>


        </div>

        <!-- .entry-content -->
        <?php 
        
        $svg_icono = '<svg class="icono" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
            <path d="M4.27731 4.91733C4.2227 4.88005 4.16124 4.85397 4.09648 4.84061C4.03172 4.82724 3.96495 4.82685 3.90004 4.83946C3.83513 4.85207 3.77337 4.87743 3.71833 4.91408C3.66329 4.95072 3.61606 4.99792 3.57938 5.05293C3.5427 5.10795 3.5173 5.1697 3.50465 5.2346C3.49199 5.2995 3.49234 5.36627 3.50566 5.43104C3.51899 5.4958 3.54502 5.55728 3.58227 5.61192C3.61952 5.66656 3.66723 5.71326 3.72265 5.74933L4.27731 4.91733ZM12.2793 5.74733C12.388 5.6731 12.4631 5.55898 12.4882 5.42974C12.5133 5.3005 12.4865 5.16658 12.4134 5.05703C12.3404 4.94749 12.2271 4.87117 12.0982 4.84464C11.9692 4.81811 11.835 4.84351 11.7246 4.91533L12.2793 5.74733ZM3.99998 2.5H12V1.5H3.99998V2.5ZM14.1666 4.66667V11.3333H15.1666V4.66667H14.1666ZM12 13.5H3.99998V14.5H12V13.5ZM1.83331 11.3333V4.66667H0.833313V11.3333H1.83331ZM3.99998 13.5C3.42534 13.5 2.87424 13.2717 2.46791 12.8654C2.06159 12.4591 1.83331 11.908 1.83331 11.3333H0.833313C0.833313 12.1732 1.16694 12.9786 1.76081 13.5725C2.35467 14.1664 3.16013 14.5 3.99998 14.5V13.5ZM14.1666 11.3333C14.1666 11.908 13.9384 12.4591 13.532 12.8654C13.1257 13.2717 12.5746 13.5 12 13.5V14.5C12.8398 14.5 13.6453 14.1664 14.2392 13.5725C14.833 12.9786 15.1666 12.1732 15.1666 11.3333H14.1666ZM12 2.5C12.5746 2.5 13.1257 2.72827 13.532 3.1346C13.9384 3.54093 14.1666 4.09203 14.1666 4.66667H15.1666C15.1666 3.82681 14.833 3.02136 14.2392 2.4275C13.6453 1.83363 12.8398 1.5 12 1.5V2.5ZM3.99998 1.5C3.16013 1.5 2.35467 1.83363 1.76081 2.4275C1.16694 3.02136 0.833313 3.82681 0.833313 4.66667H1.83331C1.83331 4.09203 2.06159 3.54093 2.46791 3.1346C2.87424 2.72827 3.42534 2.5 3.99998 2.5V1.5ZM3.72265 5.74933L6.24331 7.43L6.79798 6.598L4.27731 4.91733L3.72265 5.74933ZM9.75665 7.43L12.2773 5.74933L11.7226 4.91733L9.20198 6.598L9.75665 7.43ZM6.24331 7.43C6.76352 7.77684 7.37475 7.96192 7.99998 7.96192C8.62521 7.96192 9.23644 7.77684 9.75665 7.43L9.20198 6.598C8.84604 6.83534 8.42779 6.96199 7.99998 6.96199C7.57216 6.96199 7.15392 6.83534 6.79798 6.598L6.24331 7.43Z" fill="#212427" fill-opacity="0.88"/>
        </svg>';
        $svg_flecha = '<svg class="flecha" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
            <path d="M4.97938 6.27602C4.87577 6.19318 4.74349 6.1549 4.61165 6.16959C4.47982 6.18428 4.35921 6.25074 4.27638 6.35435C4.19354 6.45796 4.15526 6.59024 4.16995 6.72207C4.18464 6.85391 4.2511 6.97452 4.35471 7.05735L4.97938 6.27602ZM8.00004 9.33335L7.68738 9.72402C7.77603 9.79494 7.88618 9.83357 7.99971 9.83357C8.11324 9.83357 8.22339 9.79494 8.31204 9.72402L8.00004 9.33335ZM11.6454 7.05735C11.6976 7.01668 11.7412 6.96606 11.7736 6.90842C11.8061 6.85078 11.8268 6.78726 11.8346 6.72156C11.8423 6.65585 11.837 6.58926 11.8188 6.52564C11.8006 6.46202 11.77 6.40264 11.7287 6.35094C11.6874 6.29924 11.6363 6.25625 11.5783 6.22446C11.5203 6.19267 11.4565 6.17271 11.3907 6.16575C11.3249 6.15878 11.2584 6.16493 11.195 6.18386C11.1316 6.20279 11.0726 6.23412 11.0214 6.27602L11.6454 7.05735ZM4.35404 7.05735L7.68738 9.72402L8.31204 8.94335L4.97871 6.27668L4.35404 7.05735ZM8.31204 9.72402L11.6454 7.05735L11.0214 6.27602L7.68804 8.94268L8.31204 9.72402Z" fill="#212427" fill-opacity="0.88"/>
        </svg>';
        
        ?>

        <aside class="sidebar">

            <div class="entry-categories">
                <h2 class="entry-categories__title">Categorías Actualidad</h2>
                <div class="entry-categories__items">
                    <div class="entry-categories__item">
                        <div class="entry-categories__tab">
                            <div>
                                <?php echo $svg_icono; ?>
                                <p class="text">Tipo de estudio</p>
                            </div>
                            <?php echo $svg_flecha; ?>
                        </div>
                        <ul class="entry-categories__tab-content">
                            <li class="element">
                                <a class="link" href="/blog/fp-grado-medio/">FP Grado Medio</a>
                            </li>
                            <li class="element">
                                <a class="link" href="/blog/fp-grado-superior/">FP Grado Superior</a>
                            </li>
                            <li class="element">
                                <a class="link" href="/blog/master/">Máster</a>
                            </li>
                            <li class="element">
                                <a class="link" href="/blog/cursos-de-experto/">Cursos de Experto</a>
                            </li>
                            <li class="element">
                                <a class="link" href="/blog/curso-de-certificacion-oficial/">Curso de Certificación Oficial</a>
                            </li>
                            <li class="element">
                                <a class="link" href="/blog/formacion-para-alumnos-nee/">Formación para Alumnos NEE</a>
                            </li>
                            <li class="element">
                                <a class="link" href="/blog/otros-cursos/">Otros Cursos</a>
                            </li>
                        </ul>
                    </div>
                    <div class="entry-categories__item">
                        <div class="entry-categories__tab">
                            <div>
                                <?php echo $svg_icono; ?>
                                <p class="text">Familia profesional</p>
                            </div>
                            <?php echo $svg_flecha; ?>
                        </div>
                        <ul class="entry-categories__tab-content">
                            <li class="element">
                                <a class="link" href="/blog/direccion-gestion-y-finanzas/">Dirección, Gestión y Finanzas</a>
                            </li>
                            <li class="element">
                                <a class="link" href="/blog/educacion-y-humanidades/">Educación y Humanidades</a>
                            </li>
                            <li class="element">
                                <a class="link" href="/blog/marketing-y-publicidad/">Marketing y Publicidad</a>
                            </li>
                            <li class="element">
                                <a class="link" href="/blog/audiovisuales-y-3d/">Audiovisuales y 3D</a>
                            </li>
                            <li class="element">
                                <a class="link" href="/blog/informatica/">Informática y Comunicaciones</a>
                            </li>
                            <li class="element">
                                <a class="link" href="/blog/quimica/">Química</a>
                            </li>
                            <li class="element">
                                <a class="link" href="/blog/sanidad/">Sanidad</a>
                            </li>
                            <li class="element">
                                <a class="link" href="/blog/servicios-socioculturales-y-a-la-comunidad/">Servicios Socioculturales y a la Comunidad</a>
                            </li>
                            <li class="element">
                                <a class="link" href="/blog/deporte/">Deporte</a>
                            </li>
                        </ul>
                    </div>
                    <div class="entry-categories__item">
                        <div class="entry-categories__tab">
                            <div>
                                <?php echo $svg_icono; ?>
                                <p class="text">Campus</p>
                            </div>
                            <?php echo $svg_flecha; ?>
                        </div>
                        <ul class="entry-categories__tab-content">
                            <li class="element">
                                <a class="link" href="/blog/fp-madrid/">Madrid</a>
                            </li>
                            <li class="element">
                                <a class="link" href="/blog/fp-sevilla/">Sevilla</a>
                            </li>
                            <li class="element">
                                <a class="link" href="/blog/fp-valencia/">Valencia</a>
                            </li>
                            <li class="element">
                                <a class="link" href="/blog/fp-online/">Online</a>
                            </li>
                            <li class="element">
                                <a class="link" href="/blog/fp-semipresencial/">Semipresencial</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <hr>

            <div class="entry-destacados">
                <?php 
                    include __DIR__ . '../../../boo/includes/single/sidebar-post.php'; 
                ?>
            </div>
        </aside>


    </div>

</article><!-- #post-<?php the_ID(); ?> -->