<?php
/**
* Template Name: Category
*/

$categoria_id = get_queried_object_id(); // Obtiene el ID de la categoría actual
$titulo_hero = ($categoria_id == 104) ? 'Actualidad' : single_cat_title('', false);
$descripcion_categoria = category_description($categoria_id);

get_header();
?>
<div class="entry-content">
    <div class="hero-banner">
        <?php include __DIR__ . "/boo/functions/breadcrumbs.php"; ?>

        <figure class="hero-banner__img">
            
        </figure>

        <div class="hero-banner__content">
            <div class="hero-banner__texts">
                <h1 class="hero-banner__title"><?= $titulo_hero; ?></h1>
                <?php
                if (!empty($descripcion_categoria)) { ?>
                    <div class="hero-banner__text">
                        <p><?= $descripcion_categoria; ?></p>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
	<div class="wp-block-columns alignwide pb-xxxl py-6xl">
		<div class="wp-block-column">
            <?php 
                //SI ES CATEGORY 104 --> PAGINA BLOG // SI NO --> RESTO DE CATEGORIES
                include_once (
                    is_category('104') ? 'boo/includes/blog-content.php' : 'boo/includes/blog-child-content.php'
                );
            ?>
		</div>
	</div>
</div>
<?php
get_footer();
