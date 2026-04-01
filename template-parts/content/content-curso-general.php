<?php
/**
 * Template part for displaying page content in page.php
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package WordPress
 * @subpackage Twenty_Twenty_One
 * @since Twenty Twenty-One 1.0
 */

?>

<main id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

	<div class="entry-content">
		<?php
		the_content();
		$curso_actual_id = get_the_ID();

		$tipo_estudio_terms = get_the_terms($curso_actual_id, 'tipo');
		$familia_profesional_terms = get_the_terms($curso_actual_id, 'familia');

		// Obtener los slugs de los términos
		$tipo_estudio_slug = ($tipo_estudio_terms) ? $tipo_estudio_terms[0]->slug : null;
		$familia_profesional_slug = ($familia_profesional_terms) ? $familia_profesional_terms[0]->slug : null;
		
		?>

		<?php
			/**
			 * TESMONIALES
			*/
			include __DIR__ . '../../../boo/includes/curso-campus/testimoniales.php'; 
		?>
		
		<?php
			/**
			 * TAMBIEN TE PUEDE INTERESAR
			*/
			$estudios_relacionados = get_field('estudios_relacionados');

			if (!empty($estudios_relacionados)) {
                // Si tiene contenido, incluir el bloque de estudios relacionados
            
                include __DIR__ . '/../../boo/includes/curso-campus/grados-relacionados-editable.php'; 
                
            } else {
                // Si no tiene contenido, incluir grados relacionados
             
                include __DIR__ . '../../../boo/includes/curso-general/grados-relacionados-general.php';  
                
            }

		?>	
		
	</div><!-- .entry-content -->
	
</main><!-- #post-<?php the_ID(); ?> -->
