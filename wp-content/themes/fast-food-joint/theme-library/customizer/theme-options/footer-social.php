<?php
/**
 * Footer Social Icons
 *
 * @package fast_food_joint
 */

$wp_customize->add_section(
	'fast_food_joint_footer_icon_options',
	array(
		'panel' => 'fast_food_joint_theme_options',
		'title' => esc_html__( 'Footer Social Icons', 'fast-food-joint' ),
	)
);

// Add Separator Custom Control
$wp_customize->add_setting( 'fast_food_joint_footer_icon_separators', array(
	'sanitize_callback' => 'sanitize_text_field',
) );

$wp_customize->add_control( new Fast_Food_Joint_Separator_Custom_Control( $wp_customize, 'fast_food_joint_footer_icon_separators', array(
	'label' => __( 'Footer Icon Settings', 'fast-food-joint' ),
	'section' => 'fast_food_joint_footer_icon_options',
	'settings' => 'fast_food_joint_footer_icon_separators',
)));

// Footer Section - Enable Section.
$wp_customize->add_setting(
	'fast_food_joint_enable_footer_icon_section',
	array(
		'default'           => true,
		'sanitize_callback' => 'fast_food_joint_sanitize_switch',
	)
);

$wp_customize->add_control(
	new Fast_Food_Joint_Toggle_Switch_Custom_Control(
		$wp_customize,
		'fast_food_joint_enable_footer_icon_section',
		array(
			'label'    => esc_html__( 'Show / Hide Footer Icon', 'fast-food-joint' ),
			'section'  => 'fast_food_joint_footer_icon_options',
			'settings' => 'fast_food_joint_enable_footer_icon_section',
		)
	)
);

// Add setting for Facebook Link
$wp_customize->add_setting(
	'fast_food_joint_footer_facebook_link',
	array(
		'default'           => 'https://www.facebook.com/',
		'sanitize_callback' => 'esc_url_raw',
	)
);

$wp_customize->add_control(
	'fast_food_joint_footer_facebook_link',
	array(
		'label'           => esc_html__( 'Facebook Link', 'fast-food-joint'  ),
		'section'         => 'fast_food_joint_footer_icon_options',
		'settings'        => 'fast_food_joint_footer_facebook_link',
		'type'      => 'url'
	)
);

// Add setting for Facebook Icon Changing
$wp_customize->add_setting(
	'fast_food_joint_facebook_icon',
	array(
        'default' => 'fab fa-facebook-f',
		'sanitize_callback' => 'sanitize_text_field',
		'capability' => 'edit_theme_options',
		
	)
);	

$wp_customize->add_control(new Fast_Food_Joint_Change_Icon_Control($wp_customize, 
	'fast_food_joint_facebook_icon',
	array(
	    'label'   		=> __('Facebook Icon','fast-food-joint'),
	    'section' 		=> 'fast_food_joint_footer_icon_options',
		'iconset' => 'fb',
	))  
);


// Add setting for Twitter Link
$wp_customize->add_setting(
	'fast_food_joint_footer_twitter_link',
	array(
		'default'           => 'https://x.com/',
		'sanitize_callback' => 'esc_url_raw',
	)
);

$wp_customize->add_control(
	'fast_food_joint_footer_twitter_link',
	array(
		'label'           => esc_html__( 'Twitter Link', 'fast-food-joint'  ),
		'section'         => 'fast_food_joint_footer_icon_options',
		'settings'        => 'fast_food_joint_footer_twitter_link',
		'type'      => 'url'
	)
);

// Add setting for Twitter Icon Changing
$wp_customize->add_setting(
	'fast_food_joint_twitter_icon',
	array(
        'default' => 'fab fa-twitter',
		'sanitize_callback' => 'sanitize_text_field',
		'capability' => 'edit_theme_options',
		
	)
);	

$wp_customize->add_control(new Fast_Food_Joint_Change_Icon_Control($wp_customize, 
	'fast_food_joint_twitter_icon',
	array(
	    'label'   		=> __('Twitter Icon','fast-food-joint'),
	    'section' 		=> 'fast_food_joint_footer_icon_options',
		'iconset' => 'fb',
	))  
);

// Add setting for Instagram Link
$wp_customize->add_setting(
	'fast_food_joint_footer_instagram_link',
	array(
		'default'           => 'https://www.instagram.com/',
		'sanitize_callback' => 'esc_url_raw',
	)
);

$wp_customize->add_control(
	'fast_food_joint_footer_instagram_link',
	array(
		'label'           => esc_html__( 'Instagram Link', 'fast-food-joint'  ),
		'section'         => 'fast_food_joint_footer_icon_options',
		'settings'        => 'fast_food_joint_footer_instagram_link',
		'type'      => 'url'
	)
);

// Add setting for Instagram Icon Changing
$wp_customize->add_setting(
	'fast_food_joint_instagram_icon',
	array(
        'default' => 'fab fa-instagram',
		'sanitize_callback' => 'sanitize_text_field',
		'capability' => 'edit_theme_options',
		
	)
);	

$wp_customize->add_control(new Fast_Food_Joint_Change_Icon_Control($wp_customize, 
	'fast_food_joint_instagram_icon',
	array(
	    'label'   		=> __('Instagram Icon','fast-food-joint'),
	    'section' 		=> 'fast_food_joint_footer_icon_options',
		'iconset' => 'fb',
	))  
);

// Add setting for Linkedin Link
$wp_customize->add_setting(
	'fast_food_joint_footer_linkedin_link',
	array(
		'default'           => 'https://in.linkedin.com/',
		'sanitize_callback' => 'esc_url_raw',
	)
);

$wp_customize->add_control(
	'fast_food_joint_footer_linkedin_link',
	array(
		'label'           => esc_html__( 'Linkedin Link', 'fast-food-joint'  ),
		'section'         => 'fast_food_joint_footer_icon_options',
		'settings'        => 'fast_food_joint_footer_linkedin_link',
		'type'      => 'url'
	)
);

// Add setting for Linkedin Icon Changing
$wp_customize->add_setting(
	'fast_food_joint_linkedin_icon',
	array(
        'default' => 'fab fa-linkedin',
		'sanitize_callback' => 'sanitize_text_field',
		'capability' => 'edit_theme_options',
		
	)
);	

$wp_customize->add_control(new Fast_Food_Joint_Change_Icon_Control($wp_customize, 
	'fast_food_joint_linkedin_icon',
	array(
	    'label'   		=> __('Linkedin Icon','fast-food-joint'),
	    'section' 		=> 'fast_food_joint_footer_icon_options',
		'iconset' => 'fb',
	))  
);

// Add setting for Youtube Link
$wp_customize->add_setting(
	'fast_food_joint_footer_youtube_link',
	array(
		'default'           => 'https://www.youtube.com/',
		'sanitize_callback' => 'esc_url_raw',
	)
);

$wp_customize->add_control(
	'fast_food_joint_footer_youtube_link',
	array(
		'label'           => esc_html__( 'Youtube Link', 'fast-food-joint'  ),
		'section'         => 'fast_food_joint_footer_icon_options',
		'settings'        => 'fast_food_joint_footer_youtube_link',
		'type'      => 'url'
	)
);

// Add setting for Youtube Icon Changing
$wp_customize->add_setting(
	'fast_food_joint_youtube_icon',
	array(
        'default' => 'fab fa-youtube',
		'sanitize_callback' => 'sanitize_text_field',
		'capability' => 'edit_theme_options',
		
	)
);	

$wp_customize->add_control(new Fast_Food_Joint_Change_Icon_Control($wp_customize, 
	'fast_food_joint_youtube_icon',
	array(
	    'label'   		=> __('Youtube Icon','fast-food-joint'),
	    'section' 		=> 'fast_food_joint_footer_icon_options',
		'iconset' => 'fb',
	))  
);

//Icon Alignment
$wp_customize->add_setting(
	'fast_food_joint_footer_social_align',
	array(
		'default' 			=> 'center',
		'sanitize_callback' => 'sanitize_text_field'
	)
);

$wp_customize->add_control(
	'fast_food_joint_footer_social_align',
	array(
		'label' => __('Icon Alignment ','fast-food-joint'),
		'section' => 'fast_food_joint_footer_icon_options',
		'type'			=> 'select',
		'choices' => 
		array(
			'left' => __('Left','fast-food-joint'),
			'right' => __('Right','fast-food-joint'),
			'center' => __('Center','fast-food-joint'),
		),
	)
);