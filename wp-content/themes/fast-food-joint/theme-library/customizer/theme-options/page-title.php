<?php

/**
 * Pige Title Options
 *
 * @package fast_food_joint
 */



$wp_customize->add_section(
	'fast_food_joint_page_title_options',
	array(
		'panel' => 'fast_food_joint_theme_options',
		'title' => esc_html__( 'Page Title', 'fast-food-joint' ),
	)
);

$wp_customize->add_setting(
    'fast_food_joint_page_header_visibility',
    array(
        'default'           => 'all-devices',
        'sanitize_callback' => 'fast_food_joint_sanitize_select',
    )
);

$wp_customize->add_control(
    new WP_Customize_Control(
        $wp_customize,
        'fast_food_joint_page_header_visibility',
        array(
            'label'    => esc_html__( 'Page Header Visibility', 'fast-food-joint' ),
            'type'     => 'select',
            'section'  => 'fast_food_joint_page_title_options',
            'settings' => 'fast_food_joint_page_header_visibility',
            'priority' => 10,
            'choices'  => array(
                'all-devices'        => esc_html__( 'Show on all devices', 'fast-food-joint' ),
                'hide-tablet'        => esc_html__( 'Hide on Tablet', 'fast-food-joint' ),
                'hide-mobile'        => esc_html__( 'Hide on Mobile', 'fast-food-joint' ),
                'hide-tablet-mobile' => esc_html__( 'Hide on Tablet & Mobile', 'fast-food-joint' ),
                'hide-all-devices'   => esc_html__( 'Hide on all devices', 'fast-food-joint' ),
            ),
        )
    )
);


$wp_customize->add_setting( 'fast_food_joint_page_title_background_separator', array(
	'sanitize_callback' => 'sanitize_text_field',
) );

$wp_customize->add_control( new Fast_Food_Joint_Separator_Custom_Control( $wp_customize, 'fast_food_joint_page_title_background_separator', array(
	'label' => __( 'Page Title BG Image & Color Setting', 'fast-food-joint' ),
	'section' => 'fast_food_joint_page_title_options',
	'settings' => 'fast_food_joint_page_title_background_separator',
)));


$wp_customize->add_setting(
	'fast_food_joint_page_header_style',
	array(
		'sanitize_callback' => 'fast_food_joint_sanitize_switch',
		'default'           => False,
	)
);

$wp_customize->add_control(
	new Fast_Food_Joint_Toggle_Switch_Custom_Control(
		$wp_customize,
		'fast_food_joint_page_header_style',
		array(
			'label'   => esc_html__('Page Title Background Image', 'fast-food-joint'),
			'section' => 'fast_food_joint_page_title_options',
		)
	)
);

$wp_customize->add_setting( 'fast_food_joint_page_header_background_image', array(
    'default' => '',
    'sanitize_callback' => 'esc_url_raw',
) );

$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'fast_food_joint_page_header_background_image', array(
    'label'    => __( 'Background Image', 'fast-food-joint' ),
    'section'  => 'fast_food_joint_page_title_options',
	'description' => __('Choose either a background image or a color. If a background image is selected, the background color will not be visible.', 'fast-food-joint'),
    'settings' => 'fast_food_joint_page_header_background_image',
	'active_callback' => 'fast_food_joint_is_pagetitle_bcakground_image_enabled',
)));


$wp_customize->add_setting('fast_food_joint_page_header_image_height', array(
	'default'           => 200,
	'sanitize_callback' => 'fast_food_joint_sanitize_range_value',
));

$wp_customize->add_control(new Fast_Food_Joint_Customize_Range_Control($wp_customize, 'fast_food_joint_page_header_image_height', array(
		'label'       => __('Image Height', 'fast-food-joint'),
		'section'     => 'fast_food_joint_page_title_options',
		'settings'    => 'fast_food_joint_page_header_image_height',
		'active_callback' => 'fast_food_joint_is_pagetitle_bcakground_image_enabled',
		'input_attrs' => array(
			'min'  => 0,
			'max'  => 1000,
			'step' => 5,
		),
)));


$wp_customize->add_setting('fast_food_joint_page_title_background_color_setting', array(
    'default' => '#f5f5f5',
    'sanitize_callback' => 'sanitize_hex_color',
));

$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'fast_food_joint_page_title_background_color_setting', array(
    'label' => __('Page Title Background Color', 'fast-food-joint'),
    'section' => 'fast_food_joint_page_title_options',
)));

$wp_customize->add_setting('fast_food_joint_pagetitle_height', array(
    'default'           => 50,
    'sanitize_callback' => 'fast_food_joint_sanitize_range_value',
));

$wp_customize->add_control(new Fast_Food_Joint_Customize_Range_Control($wp_customize, 'fast_food_joint_pagetitle_height', array(
    'label'       => __('Set Height', 'fast-food-joint'),
    'description' => __('This setting controls the page title height when no background image is set. If a background image is set, this setting will not apply.', 'fast-food-joint'),
    'section'     => 'fast_food_joint_page_title_options',
    'settings'    => 'fast_food_joint_pagetitle_height',
    'input_attrs' => array(
        'min'  => 0,
        'max'  => 300,
        'step' => 5,
    ),
)));


$wp_customize->add_setting( 'fast_food_joint_page_title_style_separator', array(
	'sanitize_callback' => 'sanitize_text_field',
) );

$wp_customize->add_control( new Fast_Food_Joint_Separator_Custom_Control( $wp_customize, 'fast_food_joint_page_title_style_separator', array(
	'label' => __( 'Page Title Styling Setting', 'fast-food-joint' ),
	'section' => 'fast_food_joint_page_title_options',
	'settings' => 'fast_food_joint_page_title_style_separator',
)));


$wp_customize->add_setting( 'fast_food_joint_page_header_heading_tag', array(
	'default'   => 'h1',
	'sanitize_callback' => 'fast_food_joint_sanitize_select',
) );

$wp_customize->add_control( 'fast_food_joint_page_header_heading_tag', array(
	'label'   => __( 'Page Title Heading Tag', 'fast-food-joint' ),
	'section' => 'fast_food_joint_page_title_options',
	'type'    => 'select',
	'choices' => array(
		'h1' => __( 'H1', 'fast-food-joint' ),
		'h2' => __( 'H2', 'fast-food-joint' ),
		'h3' => __( 'H3', 'fast-food-joint' ),
		'h4' => __( 'H4', 'fast-food-joint' ),
		'h5' => __( 'H5', 'fast-food-joint' ),
		'h6' => __( 'H6', 'fast-food-joint' ),
		'p' => __( 'p', 'fast-food-joint' ),
		'a' => __( 'a', 'fast-food-joint' ),
		'div' => __( 'div', 'fast-food-joint' ),
		'span' => __( 'span', 'fast-food-joint' ),
	),
) );



$wp_customize->add_setting('fast_food_joint_page_header_layout', array(
	'default' => 'left',
	'sanitize_callback' => 'sanitize_text_field',
));

$wp_customize->add_control('fast_food_joint_page_header_layout', array(
	'label' => __('Style', 'fast-food-joint'),
	'section' => 'fast_food_joint_page_title_options',
	'description' => __('"Flex Layout Style" wont work below 600px (mobile media)', 'fast-food-joint'),
	'settings' => 'fast_food_joint_page_header_layout',
	'type' => 'radio',
	'choices' => array(
		'left' => __('Classic', 'fast-food-joint'),
		'right' => __('Aligned Right', 'fast-food-joint'),
		'center' => __('Centered Focus', 'fast-food-joint'),
		'flex' => __('Flex Layout', 'fast-food-joint'),
	),
));