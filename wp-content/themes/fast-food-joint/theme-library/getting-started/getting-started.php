<?php
/**
 * Getting Started Page.
 *
 * @package fast_food_joint
 */


if( ! function_exists( 'fast_food_joint_getting_started_menu' ) ) :
/**
 * Adding Getting Started Page in admin menu
 */
function fast_food_joint_getting_started_menu(){	
	add_theme_page(
		__( 'Getting Started', 'fast-food-joint' ),
		__( 'Getting Started', 'fast-food-joint' ),
		'manage_options',
		'fast-food-joint-getting-started',
		'fast_food_joint_getting_started_page'
	);
}
endif;
add_action( 'admin_menu', 'fast_food_joint_getting_started_menu' );

if( ! function_exists( 'fast_food_joint_getting_started_admin_scripts' ) ) :
/**
 * Load Getting Started styles in the admin
 */
function fast_food_joint_getting_started_admin_scripts( $hook ){
	// Load styles only on our page
	if( 'appearance_page_fast-food-joint-getting-started' != $hook ) return;

    wp_enqueue_style( 'fast-food-joint-getting-started', get_template_directory_uri() . '/resource/css/getting-started.css', false, FAST_FOOD_JOINT_THEME_VERSION );

    wp_enqueue_script( 'fast-food-joint-getting-started', get_template_directory_uri() . '/resource/js/getting-started.js', array( 'jquery' ), FAST_FOOD_JOINT_THEME_VERSION, true );
}
endif;
add_action( 'admin_enqueue_scripts', 'fast_food_joint_getting_started_admin_scripts' );

if( ! function_exists( 'fast_food_joint_getting_started_page' ) ) :
/**
 * Callback function for admin page.
*/
function fast_food_joint_getting_started_page(){ 
	$fast_food_joint_theme = wp_get_theme();?>
	<div class="wrap getting-started container">
		<div class="getting-info">
			<div class="theme-intro">
				<div class="intro-wrap">
					<div class="intro cointaner">
						<div class="intro-content">
							<h3><?php echo esc_html( 'Welcome to', 'fast-food-joint' );?> <span class="theme-name"><?php echo esc_html( FAST_FOOD_JOINT_THEME_NAME ); ?></span></h3>
							<p class="about-text">
								<?php
								// Remove last sentence of description.
								$fast_food_joint_description = explode( '. ', $fast_food_joint_theme->get( 'Description' ) );

								$fast_food_joint_description = implode( '. ', $fast_food_joint_description );

								echo esc_html( $fast_food_joint_description . '' );
							?></p>
							<div class="btns-getstart">
								<a href="<?php echo esc_url( FAST_FOOD_JOINT_PREMIUM_PAGE ); ?>" target="_blank" class="button button-primary"><?php esc_html_e( 'Get Premium', 'fast-food-joint' ); ?></a>
								<a href="<?php echo esc_url( FAST_FOOD_JOINT_PRO_DEMO ); ?>" target="_blank" class="button button-primary"><?php esc_html_e( 'Live Demo', 'fast-food-joint' ); ?></a>
								<a href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>" target="_blank" class="button button-primary"><?php esc_html_e( 'Customize Theme', 'fast-food-joint' ); ?></a>
							</div>
							<div class="btns-wizard">
                                <?php if ( ! get_option('is-demo-imported') ) : ?>
                                    <a class="wizard" href="<?php echo esc_url( admin_url( 'themes.php?page=fastfoodjoint-wizard' ) ); ?>" class="button button-primary"><?php esc_html_e( 'Import Theme Demo', 'fast-food-joint' ); ?></a>
                                <?php else : ?>
                                    <a target="_blank" href="<?php echo esc_url( home_url() ); ?>" class="button button-primary view-site">
                                        <?php esc_html_e( 'Visit Your Website', 'fast-food-joint' ); ?>
                                    </a>
                                <?php endif; ?>
  							</div>
						</div>
						<div class="intro-img">
							<img src="<?php echo esc_url(get_template_directory_uri()) .'/theme-library/getting-started/images/bundle.png'; ?>" />										
							<br>
							<h4 class="bundle-text"><?php esc_html_e( 'WP Theme Bundle', 'fast-food-joint' ); ?></h4>
							<p class="about-text"><?php esc_html_e('Get access to a collection of premium WordPress themes in one bundle. Enjoy effortless website building, full customization, and dedicated customer support for a smooth, professional web experience.', 'fast-food-joint'); ?></p>
							<a class="button button-primary" href="<?php echo esc_url( FAST_FOOD_JOINT_BUNDLE_PAGE ); ?>" title="<?php esc_attr_e( 'Go Pro', 'fast-food-joint' ); ?>" target="_blank">
								<?php esc_html_e( 'Exclusive Theme Bundle - $79', 'fast-food-joint' ); ?>
							</a>
						</div>
					</div>
				</div>
				<div class="cointaner panels">
					<ul class="inline-list">
						<li class="current">
							<a id="help" href="javascript:void(0);">
								<?php esc_html_e( 'Getting Started', 'fast-food-joint' ); ?>
							</a>
						</li>
						<li>
							<a id="free-pro-panel" href="javascript:void(0);">
								<?php esc_html_e( 'Free Vs Pro', 'fast-food-joint' ); ?>
							</a>
						</li>
					</ul>
					<div id="panel" class="panel">
						<?php require get_template_directory() . '/theme-library/getting-started/tabs/help-panel.php'; ?>
						<?php require get_template_directory() . '/theme-library/getting-started/tabs/free-vs-pro-panel.php'; ?>
						<?php require get_template_directory() . '/theme-library/getting-started/tabs/link-panel.php'; ?>
					</div>
				</div>
			</div>
			<div class="icons-info">
				<div class="icon-img">									
					<a href="<?php echo esc_url( FAST_FOOD_JOINT_REVIEW ); ?>" title="<?php esc_attr_e( 'Review Theme', 'fast-food-joint' ); ?>" target="_blank">
						<img src="<?php echo esc_url(get_template_directory_uri()) .'/theme-library/getting-started/images/icon1.png'; ?>" />	
						<?php esc_html_e( 'Review Theme', 'fast-food-joint' ); ?>
					</a>
				</div>
				<div class="icon-img">									
					<a href="<?php echo esc_url( FAST_FOOD_JOINT_SUPPORT ); ?>" title="<?php esc_attr_e( 'Contact Support', 'fast-food-joint' ); ?>" target="_blank">
						<img src="<?php echo esc_url(get_template_directory_uri()) .'/theme-library/getting-started/images/icon2.png'; ?>" />	
						<?php esc_html_e( 'Contact Support', 'fast-food-joint' ); ?>
					</a>
				</div>
				<div class="icon-img">									
					<a href="<?php echo esc_url( FAST_FOOD_JOINT_THEME_DOCUMENTATION ); ?>" title="<?php esc_attr_e( 'Free Theme Documentation', 'fast-food-joint' ); ?>" target="_blank">
						<img src="<?php echo esc_url(get_template_directory_uri()) .'/theme-library/getting-started/images/icon3.png'; ?>" />	
						<?php esc_html_e( 'Free Theme Documentation', 'fast-food-joint' ); ?>
					</a>
				</div>
			</div>	
		</div>	
	</div>
	<?php
}
endif;