<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package WordPress
 * @subpackage Twenty_Twenty_One
 * @since Twenty Twenty-One 1.0
 */

get_header();
?>

	<!-- <header class="page-header alignwide">
		<h1 class="page-title"><?php //esc_html_e( 'Nothing here', 'twentytwentyone' ); ?></h1>
	</header> -->

	<div class="entry-content">
		<div class="hero-banner">
			<figure class="hero-banner__img">
			</figure>
	
			<div class="hero-banner__content">
				<div class="hero-banner__texts">
					<h1 class="hero-banner__title">404 - No Encontrado</h1>
					<div class="hero-banner__text">
						<p class="m-none">No se pudo encontrar la página que intentas abrir.</p>
					</div>
				</div>
			</div>
		</div>
	
		<div class="py-xl">
			<div class="page-content">
				<div class="wp-block-columns">
					<div class="wp-block-column">
						<h2 class="fz-h4 mb-xl">La página a la que está intentando acceder no se ha encontrado.</h2>
						<p class="fz-ms mb-xl">Puede deberse a que la dirección se ha escrito incorrectamente o a que la página ha sido borrada. <br>
						Por favor, revise la dirección o utilice el buscador.</p>
						<p class="button large emphasis">
							<a href="/">Volver al inicio</a>
						</p>
					</div>
				</div>
				<!-- <p><?php //esc_html_e( 'It looks like nothing was found at this location. Maybe try a search?', 'twentytwentyone' ); ?></p>
				<?php //get_search_form(); ?> -->
			</div><!-- .page-content -->
		</div><!-- .error-404 -->
	</div>


<?php
get_footer();
