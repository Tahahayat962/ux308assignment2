<?php

/**
 * The header for our theme
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package fast_food_joint
 */

$fast_food_joint_menu_text_color = get_theme_mod('fast_food_joint_menu_text_color', ''); 
$fast_food_joint_sub_menu_text_color = get_theme_mod('fast_food_joint_sub_menu_text_color', ''); 

?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(get_theme_mod('fast_food_joint_website_layout', false) ? 'site-boxed--layout' : ''); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site asterthemes-site-wrapper">
<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'fast-food-joint' ); ?></a>
<?php if (get_theme_mod('fast_food_joint_enable_preloader', false)) : ?>
    <div id="loader" class="<?php echo esc_attr(get_theme_mod('fast_food_joint_preloader_style', 'style1')); ?>">
        <div class="loader-container">
            <div id="preloader">
                <?php 
                $fast_food_joint_preloader_style = get_theme_mod('fast_food_joint_preloader_style', 'style1');
                if ($fast_food_joint_preloader_style === 'style1') : ?>
                    <!-- STYLE 1 -->
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/resource/loader.gif'); ?>" alt="<?php esc_attr_e('Loading...', 'fast-food-joint'); ?>">
                <?php elseif ($fast_food_joint_preloader_style === 'style2') : ?>
                    <!-- STYLE 2 -->
                    <div class="dot"></div>
                <?php elseif ($fast_food_joint_preloader_style === 'style3') : ?>
                    <!-- STYLE 3 -->
                    <div class="bars">
                        <div class="bar"></div>
                        <div class="bar"></div>
                        <div class="bar"></div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endif; ?>
<header id="masthead" class="site-header">
           <div class="header-main-wrapper">
                <?php if ( get_theme_mod( 'fast_food_joint_enable_topbar', true ) === true ) {


                    $fast_food_joint_email_topbar_text = get_theme_mod( 'fast_food_joint_email_topbar_text', '' );
                    $fast_food_joint_email_topbar_address = get_theme_mod( 'fast_food_joint_email_topbar_address', '' );
                    $fast_food_joint_phone_topbar_address = get_theme_mod( 'fast_food_joint_phone_topbar_address', '' );

                    $fast_food_joint_topheader_button_url = get_theme_mod( 'fast_food_joint_topheader_button_url', '' );
                    $fast_food_joint_topheader_button_text = get_theme_mod( 'fast_food_joint_topheader_button_text', '' );

                ?>
            <div class="top-header-part">
                <div class="asterthemes-wrapper">
                    <div class="bottom-header-part-wrapper">
                        <div class="header-text">
                            <?php if ( ! empty( $fast_food_joint_email_topbar_text ) ) { ?>
                                <p><?php echo esc_html( $fast_food_joint_email_topbar_text ); ?></p>
                            <?php } ?>
                        </div>
                        <div class="header-contact-inner">
                            <?php if ( ! empty( $fast_food_joint_phone_topbar_address ) ) { ?>
                                <span><i class="<?php echo esc_attr(get_theme_mod('fast_food_joint_address_icon','fas fa-envelope')); ?>"></i><?php echo esc_html( $fast_food_joint_phone_topbar_address ); ?></span>
                            <?php } ?>
                            <?php if ( ! empty( $fast_food_joint_email_topbar_address ) ) { ?>
                                <span><i class="<?php echo esc_attr(get_theme_mod('fast_food_joint_location_header_icon','fas fa-map-marker-alt')); ?>"></i><?php echo esc_html( $fast_food_joint_email_topbar_address ); ?></span>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
        <div class="bottom-header-outer-wrapper">
            <div class="bottom-header-part">
                <div class="asterthemes-wrapper">
                    <div class="bottom-header-part-wrapper hello <?php echo esc_attr( get_theme_mod( 'fast_food_joint_enable_sticky_header', false ) ? 'sticky-header' : '' ); ?>">
                        <div class="bottom-header-left-part">
                            <div class="site-branding">
                                <?php
                                // Check if the 'Enable Site Logo' setting is true.
                                if ( get_theme_mod( 'fast_food_joint_enable_site_logo', true ) ) {
                                    if ( has_custom_logo() ) { ?>
                                        <div class="site-logo">
                                            <?php the_custom_logo(); ?>
                                        </div>
                                    <?php } 
                                } ?>
                                <div class="site-identity">
                                    <?php
                                    $fast_food_joint_site_title_size = get_theme_mod('fast_food_joint_site_title_size', 30);

                                    if (get_theme_mod('fast_food_joint_enable_site_title_setting', true)) {
                                        if (is_front_page() && is_home()) : ?>
                                            <h1 class="site-title" style="font-size: <?php echo esc_attr($fast_food_joint_site_title_size); ?>px;">
                                                <a href="<?php echo esc_url(home_url('/')); ?>" rel="home"><?php bloginfo('name'); ?></a>
                                            </h1>
                                        <?php else : ?>
                                            <p class="site-title" style="font-size: <?php echo esc_attr($fast_food_joint_site_title_size); ?>px;">
                                                <a href="<?php echo esc_url(home_url('/')); ?>" rel="home"><?php bloginfo('name'); ?></a>
                                            </p>
                                        <?php endif;
                                    }

                                    if (get_theme_mod('fast_food_joint_enable_tagline_setting', false)) :
                                        $fast_food_joint_description = get_bloginfo('description', 'display');
                                        if ($fast_food_joint_description || is_customize_preview()) : ?>
                                            <p class="site-description"><?php echo esc_html($fast_food_joint_description); ?></p>
                                        <?php endif;
                                    endif;
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="navigation-menus">
                            <div class="asterthemes-wrapper">
                                <div class="navigation-part">
                                    <nav id="site-navigation" class="main-navigation">
                                        <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
                                            <span></span>
                                            <span></span>
                                            <span></span>
                                        </button>
                                        <div class="main-navigation-links">
                                            <?php
                                                wp_nav_menu(
                                                    array(
                                                        'theme_location' => 'primary',
                                                    )
                                                );
                                            ?>
                                        </div>
                                        <style>
                                            /* Main Menu Links */
                                            .main-navigation ul li a, .menu a {
                                                color: <?php echo esc_attr($fast_food_joint_menu_text_color); ?>;
                                            }

                                            /* Submenu Links */
                                            .main-navigation ul.children a, 
                                            .home .main-navigation ul.children a, 
                                            .main-navigation ul.menu li .sub-menu a, 
                                            .home .main-navigation ul ul a {
                                                color: <?php echo esc_attr($fast_food_joint_sub_menu_text_color); ?>;
                                            }
                                        </style>
                                    </nav>
                                </div>
                            </div>
                        </div>
                        <div class="bottom-header-right-part nav-box">
                            <?php if ( ! empty( $fast_food_joint_topheader_button_url ) || ! empty( $fast_food_joint_topheader_button_text ) ) { ?>
                                <a class="top-button" href="<?php echo esc_url( $fast_food_joint_topheader_button_url ); ?>"><?php echo esc_html( $fast_food_joint_topheader_button_text); ?></a>
                            <?php }?>
                        </div>
                    </div>
                </div>
            </div>
        </div>      
    </div>
</header>
    <?php
    if ( ! is_front_page() || is_home() ) {
	if ( is_front_page() ) {
		require get_template_directory() . '/sections/sections.php';
		fast_food_joint_homepage_sections();
	}
	?>
    <?php
        if (!is_front_page() || is_home()) {
            get_template_part('page-header');
        }
    ?>
	<div id="content" class="site-content">
		<div class="asterthemes-wrapper">
			<div class="asterthemes-page">
			<?php } ?>
