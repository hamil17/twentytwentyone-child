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
			//CONTENIDO GUTTEMBERG
			the_content();

			$curso_actual_id = get_the_ID();
			$titulo_curso = get_the_title();
			$folleto_del_centro = get_field('folleto_del_centro');
			$tipos_de_estudio = get_the_terms($curso_actual_id, 'tipo');
			$campus = get_the_terms($curso_actual_id, 'campus_tax');
			$familia_profesional = get_the_terms($curso_actual_id, 'familia');

		?>
		<?php
			/**
			 * REQUISITOS DE ACCESO
			 * Este bloque define los requisitos de acceso para los cursos.
			 * Utiliza un campo personalizado (Custom Field, CF) dentro de los Tipos de Curso.
			 * Incluye un bloque 'repeater' que permite añadir múltiples textos, cada uno representando un requisito diferente.
			 * 
			 * $curso_actual_id: ID del curso actual, obtenido mediante get_the_ID(), usado para identificar el curso en cuestión.
			 * $tipos_de_estudio: Array de términos (taxonomía 'tipo') asociados con el curso, obtenido mediante get_the_terms().
			 */
			include __DIR__ . '../../../boo/includes/curso-campus/requisitos.php';
		?>
					
		<?php
			/**
			 * PRACTICAS Y PROFESORADO
			 * Este bloque gestiona la información de prácticas y profesorado para cada campus.
			 * Utiliza un campo personalizado (Custom Field, CF) en los términos de la taxonomía 'campus_tax'.
			 * Incluye un bloque WYSIWYG para texto libre y un bloque IMG para imágenes.
			 * 
			 * $curso_actual_id: ID del curso actual, usado para obtener el campus asociado.
			 * $campus: Array de términos (taxonomía 'campus_tax') asociados con el curso actual, obtenidos con get_the_terms().
			 */
			$bloque = get_field('bloque');
			switch($bloque){
				case 'Ocultar':
					break;
				case 'Personalizado':
					include __DIR__ . '../../../boo/includes/curso-campus/practicas-profesorado-custom.php';
					break;
				default:
					include __DIR__ . '../../../boo/includes/curso-campus/practicas-profesorado.php';
			}
		?>
	
		<?php
			/**
			 * ADMISION
			 * Este bloque gestiona la información de admisión para los tipos de curso.
			 * Utiliza un campo personalizado (Custom Field, CF) en los términos de la taxonomía 'tipo'.
			 * Incluye un bloque repeater que permite añadir múltiples elementos de Icono - Titular - WYSIWYG para cada tipo de estudio.
			 * 
			 * $curso_actual_id: ID del curso actual, utilizado para identificar y obtener el tipo de curso asociado.
			 * $tipos_de_estudio: Array de términos (taxonomía 'tipo') asociados con el curso actual, obtenidos mediante get_the_terms().
			 */

			include __DIR__ . '../../../boo/includes/curso-campus/admision.php';
		?>

		<?php
			/**
			 * FOLLETO
			 * Este bloque permite mostrar un enlace dinámico para descargar el folleto del curso.
			 * Texto dinámico "Amplia información con el folleto de NOMBRE CURSO".
			 * Utiliza el campo personalizado 'folleto_del_centro' para obtener la URL del folleto desde el propio curso.
			 * 
			 * $titulo_curso: Título del curso actual, recuperado mediante get_the_title(), usado para personalizar el mensaje.
			 * $folleto_del_centro: URL del folleto almacenada en un campo personalizado, obtenida mediante get_field('folleto_del_centro').
			 * Si la URL del folleto está disponible, se muestra un botón para descargar el folleto. Si no, no se muestra nada.
			 */

			include __DIR__ . '../../../boo/includes/curso-campus/folleto.php'; 
		?>

		<?php
			/**
			 * TESTIMONIALES
			 * Este bloque gestiona la visualización de testimoniales relacionados con la página o curso actual.
			 * Utiliza una consulta personalizada para buscar testimoniales que están explícitamente vinculados con el curso actual mediante un campo meta.
			 * 
			 * $args: Argumentos para WP_Query que especifican el tipo de post 'testimonial' y filtran por meta key 'curso-relacionado' con el valor del ID de la página actual.
			 * $query_testimoniales_curso: Objeto WP_Query que realiza la consulta de los testimoniales relacionados.
			 * $curso_titulo: Título del curso actual, usado en el encabezado de la sección de testimoniales.
			 * 
			 * Dentro del bloque de código:
			 * - Se comprueba si hay testimoniales relacionados.
			 * - Si los hay, se muestra una sección con un slider que incluye cada testimonial.
			 * - Se maneja la visualización de imágenes de fondo y se estructura el contenido en un formato de presentación con swiper (slider).
			 * 
			 * Si no hay testimoniales relacionados:
			 * - Se realiza una nueva consulta para obtener cinco testimoniales al azar.
			 * - Se muestra un bloque similar con estos testimoniales aleatorios.
			 */

			include __DIR__ . '../../../boo/includes/curso-campus/testimoniales.php'; 
		?>	
		 
		<?php 
			/**
			 * Por qué el CEU - NO GESTIONABLE EN WORDPRESS
			 * Esta sección explica las razones por las cuales elegir el CEU como institución educativa.
			 * La sección es estática y no se gestiona desde el panel de WordPress, lo que significa que cualquier cambio requiere intervención directa en el código.
			 * 
			 * $campus: Array de términos (taxonomía 'campus_tax') asociados con el curso actual, obtenidos con get_the_terms().
			 * 
			 * El contenido incluye:
			 * - Un encabezado con el título "¿Por qué el CEU?".
			 * - Un párrafo que destaca la institución como la mayor educativa privada en España.
			 * - Una serie de bloques que resaltan distintos atributos de CEU, como su historia, sus campus, y su bolsa de empleo.
			 * - Cada bloque incluye un icono SVG, un título y un texto descriptivo.
			 * - Se incluyen botones que llevan a más información sobre la institución, sus programas, y contactos.
			 */
			include __DIR__ . '../../../boo/includes/curso-campus/por-que-el-ceu.php'; 
		?>
		
		<?php

			/**
			 * También te puede interesar
			 * Este bloque de código muestra cursos relacionados basándose en varios niveles de coincidencia:
			 * 
			 * Primer IF:
			 * - Pintar todos los cursos que sean del mismo campus, tipo de curso y familia que el actual.
			 * Else:
			 * - IF:
			 *   - Pintar 6 cursos que sean del mismo campus y tipo de curso que el actual.
			 * - ELSE:
			 *   - Pintar 6 cursos que sean solo del mismo campus.
			 * Variables utilizadas:
			 * - $curso_actual_id: Almacena el ID del curso actual.
			 * - $campus_actual_terms, $tipo_estudio_terms, $familia_profesional_terms: Obtiene los términos de las taxonomías relevantes del curso actual.
			 * - $campus_actual_slug, $tipo_estudio_slug, $familia_profesional_slug: Almacena los slugs de los términos obtenidos para ser usados en las consultas.
			 */


			 $estudios_relacionados = get_field('estudios_relacionados');

			 if (!empty($estudios_relacionados)) {
				 // Si tiene contenido, incluir el bloque de estudios relacionados
			 
				 include __DIR__ . '/../../boo/includes/curso-campus/grados-relacionados-editable.php'; 
				 
			 } else {
				 // Si no tiene contenido, incluir grados relacionados
			  
				 include __DIR__ . '/../../boo/includes/curso-campus/grados-relacionados.php'; 
				 
			 }
				
			
		?>	
		
	</div><!-- .entry-content -->
	
</main><!-- #post-<?php the_ID(); ?> -->
