<?php
/**
 * Reset Theme Settings
 *
 * @package fast_food_joint
 */

$wp_customize->add_section(
	'fast_food_joint_reset_theme_options',
	array(
		'panel' => 'fast_food_joint_theme_options',
		'title' => esc_html__( 'Reset Theme Settings', 'fast-food-joint' ),
	)
);

// Add Separator Custom Control
$wp_customize->add_setting( 'fast_food_joint_reset_theme_separators', array(
	'sanitize_callback' => 'sanitize_text_field',
) );

$wp_customize->add_control( new Fast_Food_Joint_Separator_Custom_Control( $wp_customize, 'fast_food_joint_reset_theme_separators', array(
	'label' => __( 'Reset Theme', 'fast-food-joint' ),
	'section' => 'fast_food_joint_reset_theme_options',
	'settings' => 'fast_food_joint_reset_theme_separators',
)));

//Reset Demo Import
$wp_customize->add_setting( 'fast_food_joint_reset_demo_import_settings', array(
    'sanitize_callback' => 'sanitize_text_field',
) );

$wp_customize->add_control('fast_food_joint_reset_demo_import_settings',array(
        'label'   => __( 'Reset Demo Import', 'fast-food-joint' ),
        'section' => 'fast_food_joint_reset_theme_options',
        'type'    => 'button',
        'input_attrs' => array(
            'onclick' => 'ResetDemoSettings()',
        ),
));

//Reset Global Color
$wp_customize->add_setting('fast_food_joint_reset_color', array(
    'default'           => '',
    'sanitize_callback' => 'sanitize_text_field',
));

$wp_customize->add_control('fast_food_joint_reset_color', array(
    'type'    => 'button',
    'label'   => __('Reset Global Color', 'fast-food-joint'),
    'section' => 'fast_food_joint_reset_theme_options',
    'input_attrs' => array(
        'onclick' => 'ResetGlobalColor()',
    ),
));