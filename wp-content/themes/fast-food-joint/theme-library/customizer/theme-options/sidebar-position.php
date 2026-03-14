<?php

/**
 * Sidebar Position
 *
 * @package fast_food_joint
 */

$wp_customize->add_section(
	'fast_food_joint_sidebar_position',
	array(
		'title' => esc_html__( 'Sidebar Position', 'fast-food-joint' ),
		'panel' => 'fast_food_joint_theme_options',
	)
);

// Add Separator Custom Control
$wp_customize->add_setting( 'fast_food_joint_global_sidebar_separator', array(
	'sanitize_callback' => 'sanitize_text_field',
) );

$wp_customize->add_control( new Fast_Food_Joint_Separator_Custom_Control( $wp_customize, 'fast_food_joint_global_sidebar_separator', array(
	'label' => __( 'Global Sidebar Position', 'fast-food-joint' ),
	'section' => 'fast_food_joint_sidebar_position',
	'settings' => 'fast_food_joint_global_sidebar_separator',
)));


// Sidebar Position - Global Sidebar Position.
$wp_customize->add_setting(
	'fast_food_joint_sidebar_position',
	array(
		'sanitize_callback' => 'fast_food_joint_sanitize_select',
		'default'           => 'right-sidebar',
	)
);

$wp_customize->add_control(
	'fast_food_joint_sidebar_position',
	array(
		'label'   => esc_html__( 'Select Sidebar Position', 'fast-food-joint' ),
		'section' => 'fast_food_joint_sidebar_position',
		'type'    => 'select',
		'choices' => array(
			'right-sidebar' => esc_html__( 'Right Sidebar', 'fast-food-joint' ),
			'left-sidebar'  => esc_html__( 'Left Sidebar', 'fast-food-joint' ),
			'no-sidebar'    => esc_html__( 'No Sidebar', 'fast-food-joint' ),
		),
	)
);


// Add Separator Custom Control
$wp_customize->add_setting( 'fast_food_joint_post_sidebar_separator', array(
	'sanitize_callback' => 'sanitize_text_field',
) );

$wp_customize->add_control( new Fast_Food_Joint_Separator_Custom_Control( $wp_customize, 'fast_food_joint_post_sidebar_separator', array(
	'label' => __( 'Post Sidebar Position', 'fast-food-joint' ),
	'section' => 'fast_food_joint_sidebar_position',
	'settings' => 'fast_food_joint_post_sidebar_separator',
)));

// Sidebar Position - Post Sidebar Position.
$wp_customize->add_setting(
	'fast_food_joint_post_sidebar_position',
	array(
		'sanitize_callback' => 'fast_food_joint_sanitize_select',
		'default'           => 'right-sidebar',
	)
);

$wp_customize->add_control(
	'fast_food_joint_post_sidebar_position',
	array(
		'label'   => esc_html__( 'Select Sidebar Position', 'fast-food-joint' ),
		'section' => 'fast_food_joint_sidebar_position',
		'type'    => 'select',
		'choices' => array(
			'right-sidebar' => esc_html__( 'Right Sidebar', 'fast-food-joint' ),
			'left-sidebar'  => esc_html__( 'Left Sidebar', 'fast-food-joint' ),
			'no-sidebar'    => esc_html__( 'No Sidebar', 'fast-food-joint' ),
		),
	)
);


// Add Separator Custom Control
$wp_customize->add_setting( 'fast_food_joint_page_sidebar_separator', array(
	'sanitize_callback' => 'sanitize_text_field',
) );

$wp_customize->add_control( new Fast_Food_Joint_Separator_Custom_Control( $wp_customize, 'fast_food_joint_page_sidebar_separator', array(
	'label' => __( 'Page Sidebar Position', 'fast-food-joint' ),
	'section' => 'fast_food_joint_sidebar_position',
	'settings' => 'fast_food_joint_page_sidebar_separator',
)));

// Sidebar Position - Page Sidebar Position.
$wp_customize->add_setting(
	'fast_food_joint_page_sidebar_position',
	array(
		'sanitize_callback' => 'fast_food_joint_sanitize_select',
		'default'           => 'right-sidebar',
	)
);

$wp_customize->add_control(
	'fast_food_joint_page_sidebar_position',
	array(
		'label'   => esc_html__( 'Select Sidebar Position', 'fast-food-joint' ),
		'section' => 'fast_food_joint_sidebar_position',
		'type'    => 'select',
		'choices' => array(
			'right-sidebar' => esc_html__( 'Right Sidebar', 'fast-food-joint' ),
			'left-sidebar'  => esc_html__( 'Left Sidebar', 'fast-food-joint' ),
			'no-sidebar'    => esc_html__( 'No Sidebar', 'fast-food-joint' ),
		),
	)
);

// Add Separator Custom Control
$wp_customize->add_setting( 'fast_food_joint_sidebar_width_separator', array(
	'sanitize_callback' => 'sanitize_text_field',
) );

$wp_customize->add_control( new Fast_Food_Joint_Separator_Custom_Control( $wp_customize, 'fast_food_joint_sidebar_width_separator', array(
	'label' => __( 'Sidebar Width Setting', 'fast-food-joint' ),
	'section' => 'fast_food_joint_sidebar_position',
	'settings' => 'fast_food_joint_sidebar_width_separator',
)));


$wp_customize->add_setting( 'fast_food_joint_sidebar_width', array(
	'default'           => '30',
	'sanitize_callback' => 'fast_food_joint_sanitize_range_value',
) );

$wp_customize->add_control(new Fast_Food_Joint_Customize_Range_Control($wp_customize, 'fast_food_joint_sidebar_width', array(
	'section'     => 'fast_food_joint_sidebar_position',
	'label'       => __( 'Adjust Sidebar Width', 'fast-food-joint' ),
	'description' => __( 'Adjust the width of the sidebar.', 'fast-food-joint' ),
	'input_attrs' => array(
		'min'  => 10,
		'max'  => 50,
		'step' => 1,
	),
)));

$wp_customize->add_setting( 'fast_food_joint_sidebar_widget_font_size', array(
    'default'           => 24,
    'sanitize_callback' => 'absint',
) );

// Add control for site title size
$wp_customize->add_control( 'fast_food_joint_sidebar_widget_font_size', array(
    'type'        => 'number',
    'section'     => 'fast_food_joint_sidebar_position',
    'label'       => __( 'Sidebar Widgets Heading Font Size ', 'fast-food-joint' ),
    'input_attrs' => array(
        'min'  => 10,
        'max'  => 100,
        'step' => 1,
    ),
));