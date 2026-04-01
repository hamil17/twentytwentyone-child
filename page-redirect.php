<?php
/**
* Template Name: FP Redirect
*/

wp_redirect( home_url(), 301 );
exit;

get_header();

/* Start the Loop */
while ( have_posts() ) :
	the_post();

endwhile; // End of the loop.

get_footer();
