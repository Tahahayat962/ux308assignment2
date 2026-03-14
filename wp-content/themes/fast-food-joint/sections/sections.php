<?php

/**
 * Render homepage sections.
 */
function fast_food_joint_homepage_sections() {
	$fast_food_joint_homepage_sections = array_keys( fast_food_joint_get_homepage_sections() );

	foreach ( $fast_food_joint_homepage_sections as $section ) {
		require get_template_directory() . '/sections/' . $section . '.php';
	}
}