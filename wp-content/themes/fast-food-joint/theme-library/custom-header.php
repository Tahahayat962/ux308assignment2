<?php
/**
 * Sample implementation of the Custom Header feature
 *
 * @link https://developer.wordpress.org/themes/functionality/custom-headers/
 *
 * @package fast_food_joint
 */

function fast_food_joint_custom_header_setup() {
	add_theme_support( 'custom-header', apply_filters( 'fast_food_joint_custom_header_args', array(
		'default-text-color'     => 'fff',
		'header-text' 			 =>	false,
		'width'                  => 1360,
		'height'                 => 110,
		'flex-width'         	=> true,
        'flex-height'        	=> true,
		'wp-head-callback'       => 'fast_food_joint_header_style',
	) ) );
}

add_action( 'after_setup_theme', 'fast_food_joint_custom_header_setup' );

if ( ! function_exists( 'fast_food_joint_header_style' ) ) :

add_action( 'wp_enqueue_scripts', 'fast_food_joint_header_style' );
function fast_food_joint_header_style() {
	if ( get_header_image() ) :
	$fast_food_joint_custom_css = "
        .bottom-header-outer-wrapper{
			background-image:url('".esc_url(get_header_image())."') !important;
			background-position: center top;
		}";
	   	wp_add_inline_style( 'fast-food-joint-style', $fast_food_joint_custom_css );
	endif;
}
endif;