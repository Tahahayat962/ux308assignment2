<?php

/**
 * Excerpt
 *
 * @package fast_food_joint
 */

$wp_customize->add_section(
	'fast_food_joint_excerpt_options',
	array(
		'panel' => 'fast_food_joint_theme_options',
		'title' => esc_html__( 'Excerpt', 'fast-food-joint' ),
	)
);

// Excerpt - Excerpt Length.
$wp_customize->add_setting(
	'fast_food_joint_excerpt_length',
	array(
		'default'           => 20,
		'sanitize_callback' => 'absint',
		'transport'         => 'refresh',
	)
);

$wp_customize->add_control(
	'fast_food_joint_excerpt_length',
	array(
		'label'       => esc_html__( 'Excerpt Length (no. of words)', 'fast-food-joint' ),
		'section'     => 'fast_food_joint_excerpt_options',
		'settings'    => 'fast_food_joint_excerpt_length',
		'type'        => 'number',
		'input_attrs' => array(
			'min'  => 10,
			'max'  => 200,
			'step' => 1,
		),
	)
);