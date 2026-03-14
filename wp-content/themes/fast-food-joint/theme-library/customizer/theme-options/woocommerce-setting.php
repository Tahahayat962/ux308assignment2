<?php

/**
 * WooCommerce Settings
 *
 * @package fast_food_joint
 */

$wp_customize->add_section(
	'fast_food_joint_woocommerce_settings',
	array(
		'panel' => 'fast_food_joint_theme_options',
		'title' => esc_html__( 'WooCommerce Settings', 'fast-food-joint' ),
	)
);

//WooCommerce - Products per page.
$wp_customize->add_setting( 'fast_food_joint_products_per_page', array(
    'default'           => 9,
    'sanitize_callback' => 'absint',
));

$wp_customize->add_control( 'fast_food_joint_products_per_page', array(
    'type'        => 'number',
    'section'     => 'fast_food_joint_woocommerce_settings',
    'label'       => __( 'Products Per Page', 'fast-food-joint' ),
    'input_attrs' => array(
        'min'  => 0,
        'max'  => 50,
        'step' => 1,
    ),
));

//WooCommerce - Products per row.
$wp_customize->add_setting( 'fast_food_joint_products_per_row', array(
    'default'           => '3',
    'sanitize_callback' => 'fast_food_joint_sanitize_choices',
) );

$wp_customize->add_control( 'fast_food_joint_products_per_row', array(
    'label'    => __( 'Products Per Row', 'fast-food-joint' ),
    'section'  => 'fast_food_joint_woocommerce_settings',
    'settings' => 'fast_food_joint_products_per_row',
    'type'     => 'select',
    'choices'  => array(
        '2' => '2',
		'3' => '3',
		'4' => '4',
    ),
) );

//WooCommerce - Show / Hide Related Product.
$wp_customize->add_setting(
	'fast_food_joint_related_product_show_hide',
	array(
		'default'           => true,
		'sanitize_callback' => 'fast_food_joint_sanitize_switch',
	)
);

$wp_customize->add_control(
	new Fast_Food_Joint_Toggle_Switch_Custom_Control(
		$wp_customize,
		'fast_food_joint_related_product_show_hide',
		array(
			'label'   => esc_html__( 'Show / Hide Related product', 'fast-food-joint' ),
			'section' => 'fast_food_joint_woocommerce_settings',
		)
	)
);

//WooCommerce - Product Sale Position.
$wp_customize->add_setting(
	'fast_food_joint_product_sale_position', 
	array(
		'default' => 'left',
		'sanitize_callback' => 'sanitize_text_field',
	)
);

$wp_customize->add_control(
	'fast_food_joint_product_sale_position', 
	array(
		'label' => __('Product Sale Position', 'fast-food-joint'),
		'section' => 'fast_food_joint_woocommerce_settings',
		'settings' => 'fast_food_joint_product_sale_position',
		'type' => 'radio',
		'choices' => 
	array(
		'left' => __('Left', 'fast-food-joint'),
		'right' => __('Right', 'fast-food-joint'),
	),
));