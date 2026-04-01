<?php
/**
* Template Name: FP General
*/

get_header();

/* Start the Loop */
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/content/content-curso-general' );

endwhile; // End of the loop.

get_footer();
?>
<script defer>
	document.addEventListener('DOMContentLoaded', function() {
		// Selecciona todos los enlaces que cumplen con los criterios y cambia su href
		document.querySelectorAll('a.mega-menu-link[href="https://fpceu.es/contacto/"]').forEach(function(link) {
			link.setAttribute('href', '#mas-info');
		});
	});
</script>
