<?php

/**
 * Single Post Options
 *
 * @package fast_food_joint
 */

$wp_customize->add_section(
	'fast_food_joint_single_post_options',
	array(
		'title' => esc_html__( 'Single Post Options', 'fast-food-joint' ),
		'panel' => 'fast_food_joint_theme_options',
	)
);


// Post Options - Show / Hide Date.
$wp_customize->add_setting(
	'fast_food_joint_single_post_hide_date',
	array(
		'default'           => true,
		'sanitize_callback' => 'fast_food_joint_sanitize_switch',
	)
);

$wp_customize->add_control(
	new Fast_Food_Joint_Toggle_Switch_Custom_Control(
		$wp_customize,
		'fast_food_joint_single_post_hide_date',
		array(
			'label'   => esc_html__( 'Show / Hide Date', 'fast-food-joint' ),
			'section' => 'fast_food_joint_single_post_options',
		)
	)
);

// Post Options - Show / Hide Author.
$wp_customize->add_setting(
	'fast_food_joint_single_post_hide_author',
	array(
		'default'           => true,
		'sanitize_callback' => 'fast_food_joint_sanitize_switch',
	)
);

$wp_customize->add_control(
	new Fast_Food_Joint_Toggle_Switch_Custom_Control(
		$wp_customize,
		'fast_food_joint_single_post_hide_author',
		array(
			'label'   => esc_html__( 'Show / Hide Author', 'fast-food-joint' ),
			'section' => 'fast_food_joint_single_post_options',
		)
	)
);


// Post Options - Show / Hide Comments.
$wp_customize->add_setting(
	'fast_food_joint_single_post_hide_comments',
	array(
		'default'           => true,
		'sanitize_callback' => 'fast_food_joint_sanitize_switch',
	)
);

$wp_customize->add_control(
	new Fast_Food_Joint_Toggle_Switch_Custom_Control(
		$wp_customize,
		'fast_food_joint_single_post_hide_comments',
		array(
			'label'   => esc_html__( 'Show / Hide Comments', 'fast-food-joint' ),
			'section' => 'fast_food_joint_single_post_options',
		)
	)
);

// Post Options - Show / Hide Time.
$wp_customize->add_setting(
	'fast_food_joint_single_post_hide_time',
	array(
		'default'           => true,
		'sanitize_callback' => 'fast_food_joint_sanitize_switch',
	)
);

$wp_customize->add_control(
	new Fast_Food_Joint_Toggle_Switch_Custom_Control(
		$wp_customize,
		'fast_food_joint_single_post_hide_time',
		array(
			'label'   => esc_html__( 'Show / Hide Time', 'fast-food-joint' ),
			'section' => 'fast_food_joint_single_post_options',
		)
	)
);

// Post Options - Show / Hide Category.
$wp_customize->add_setting(
	'fast_food_joint_single_post_hide_category',
	array(
		'default'           => true,
		'sanitize_callback' => 'fast_food_joint_sanitize_switch',
	)
);

$wp_customize->add_control(
	new Fast_Food_Joint_Toggle_Switch_Custom_Control(
		$wp_customize,
		'fast_food_joint_single_post_hide_category',
		array(
			'label'   => esc_html__( 'Show / Hide Category', 'fast-food-joint' ),
			'section' => 'fast_food_joint_single_post_options',
		)
	)
);

// Post Options - Show / Hide Tag.
$wp_customize->add_setting(
	'fast_food_joint_post_hide_tags',
	array(
		'default'           => true,
		'sanitize_callback' => 'fast_food_joint_sanitize_switch',
	)
);

$wp_customize->add_control(
	new Fast_Food_Joint_Toggle_Switch_Custom_Control(
		$wp_customize,
		'fast_food_joint_post_hide_tags',
		array(
			'label'   => esc_html__( 'Show / Hide Tag', 'fast-food-joint' ),
			'section' => 'fast_food_joint_single_post_options',
		)
	)
);

// Post Options - Comment Title.
$wp_customize->add_setting(
	'fast_food_joint_blog_post_comment_title',
	array(
		'default'=> 'Leave a Reply',
		'sanitize_callback'	=> 'sanitize_text_field'
	)
);

$wp_customize->add_control(
	'fast_food_joint_blog_post_comment_title',
	array(
		'label'	=> __('Comment Title','fast-food-joint'),
		'input_attrs' => array(
			'placeholder' => __( 'Leave a Reply', 'fast-food-joint' ),
		),
		'section'=> 'fast_food_joint_single_post_options',
		'type'=> 'text'
	)
);