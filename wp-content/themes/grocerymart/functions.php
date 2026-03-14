<?php
/**
 * Grocerymart functions and definitions
 *
 * @package grocerymart
 * @since 1.0
 */

if ( ! function_exists( 'grocerymart_support' ) ) :
	function grocerymart_support() {

		load_theme_textdomain( 'grocerymart', get_template_directory() . '/languages' );

		// Add support for block styles.
		add_theme_support( 'wp-block-styles' );

		add_theme_support('woocommerce');

		// Enqueue editor styles.
		add_editor_style(get_stylesheet_directory_uri() . '/assets/css/editor-style.css');
	}

endif;

add_action( 'after_setup_theme', 'grocerymart_support' );

if ( ! function_exists( 'grocerymart_styles' ) ) :
	function grocerymart_styles() {
		// Register theme stylesheet.
		$grocerymart_theme_version = wp_get_theme()->get( 'Version' );

		$grocerymart_version_string = is_string( $grocerymart_theme_version ) ? $grocerymart_theme_version : false;
		wp_enqueue_style(
			'grocerymart-style',
			get_template_directory_uri() . '/style.css',
			array(),
			$grocerymart_version_string
		);

		wp_enqueue_style( 'dashicons' );

		wp_enqueue_style( 'animate-css', esc_url(get_template_directory_uri()).'/assets/css/animate.css' );

		wp_enqueue_script( 'jquery-wow', esc_url(get_template_directory_uri()) . '/assets/js/wow.js', array('jquery') );

		wp_style_add_data( 'grocerymart-style', 'rtl', 'replace' );

		//font-awesome
		wp_enqueue_style( 'fontawesome', get_template_directory_uri() . '/inc/fontawesome/css/all.css'
			, array(), '7.0.0' );

		wp_enqueue_style( 
			'owl.carousel-style', 
			get_template_directory_uri().'/assets/css/owl.carousel.css' 
		);

		wp_enqueue_script( 
			'owl.carousel-js', 
			get_template_directory_uri(). '/assets/js/owl.carousel.js', 
			array('jquery') ,
			true
		);

		// Enqueue Custom Script
		wp_enqueue_script(
		    'grocerymart-custom-script',
		    get_template_directory_uri() . '/assets/js/custom-script.js',
		    array('jquery'),
		    $grocerymart_version_string,
		    true
		);
	}
endif;

add_action( 'wp_enqueue_scripts', 'grocerymart_styles' );

// Add block patterns
require get_template_directory() . '/inc/block-patterns.php';

// Add block styles
require get_template_directory() . '/inc/block-styles.php';

// Block Filters
require get_template_directory() . '/inc/block-filters.php';

// Svg icons
require get_template_directory() . '/inc/icon-function.php';

// TGM
require_once get_template_directory() . '/inc/tgm/tgm.php';

// Force YITH Wishlist icon to show on WooCommerce product blocks
add_filter( 'render_block', function( $grocerymart_content, $grocerymart_block ) {
  if ( isset( $grocerymart_block['blockName'] ) && $grocerymart_block['blockName'] === 'woocommerce/product-button' ) {
    if ( function_exists( 'YITH_WCWL' ) ) {
      $grocerymart_wishlist_button = do_shortcode('[yith_wcwl_add_to_wishlist]');
      $grocerymart_content .= '<div class="yith-wishlist-block-overlay">' . $grocerymart_wishlist_button . '</div>';
    }
  }
  return $grocerymart_content;
}, 10, 2 );