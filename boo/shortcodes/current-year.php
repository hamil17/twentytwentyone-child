<?php
// shortcode del año actual para el copyright
function current_year() {
	$year = date('Y');
	return $year;
}
add_shortcode('year', 'current_year');