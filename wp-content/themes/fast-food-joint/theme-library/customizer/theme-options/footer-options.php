<?php

/**
 * Footer Options
 *
 * @package fast_food_joint
 */

$wp_customize->add_section(
	'fast_food_joint_footer_options',
	array(
		'panel' => 'fast_food_joint_theme_options',
		'title' => esc_html__( 'Footer Options', 'fast-food-joint' ),
	)
);


// Add Separator Custom Control
$wp_customize->add_setting( 'fast_food_joint_footer_separators', array(
	'sanitize_callback' => 'sanitize_text_field',
) );

$wp_customize->add_control( new Fast_Food_Joint_Separator_Custom_Control( $wp_customize, 'fast_food_joint_footer_separators', array(
	'label' => __( 'Footer Settings', 'fast-food-joint' ),
	'section' => 'fast_food_joint_footer_options',
	'settings' => 'fast_food_joint_footer_separators',
)));

// Footer Section - Enable Section.
$wp_customize->add_setting(
	'fast_food_joint_enable_footer_section',
	array(
		'default'           => true,
		'sanitize_callback' => 'fast_food_joint_sanitize_switch',
	)
);

$wp_customize->add_control(
	new Fast_Food_Joint_Toggle_Switch_Custom_Control(
		$wp_customize,
		'fast_food_joint_enable_footer_section',
		array(
			'label'    => esc_html__( 'Show / Hide Footer', 'fast-food-joint' ),
			'section'  => 'fast_food_joint_footer_options',
			'settings' => 'fast_food_joint_enable_footer_section',
		)
	)
);

// column // 
$wp_customize->add_setting(
	'fast_food_joint_footer_widget_column',
	array(
        'default'			=> '4',
		'capability'     	=> 'edit_theme_options',
		'sanitize_callback' => 'fast_food_joint_sanitize_select',
		
	)
);	

$wp_customize->add_control(
	'fast_food_joint_footer_widget_column',
	array(
	    'label'   		=> __('Select Widget Column','fast-food-joint'),
		'description' => __('Note: Default footer widgets are shown. Add your preferred widgets in (Appearance > Widgets > Footer) to see changes.', 'fast-food-joint'),
	    'section' 		=> 'fast_food_joint_footer_options',
		'type'			=> 'select',
		'choices'        => 
		array(
			'' => __( 'None', 'fast-food-joint' ),
			'1' => __( '1 Column', 'fast-food-joint' ),
			'2' => __( '2 Column', 'fast-food-joint' ),
			'3' => __( '3 Column', 'fast-food-joint' ),
			'4' => __( '4 Column', 'fast-food-joint' )
		) 
	) 
);

//  BG Color // 
$wp_customize->add_setting('fast_food_joint_footer_background_color_setting', array(
    'default' => '',
    'sanitize_callback' => 'sanitize_hex_color',
));

$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'fast_food_joint_footer_background_color_setting', array(
    'label' => __('Footer Background Color', 'fast-food-joint'),
    'section' => 'fast_food_joint_footer_options',
)));

// Footer Background Image Setting
$wp_customize->add_setting('fast_food_joint_footer_background_image_setting', array(
    'default' => '',
    'sanitize_callback' => 'esc_url_raw',
));

$wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'fast_food_joint_footer_background_image_setting', array(
    'label' => __('Footer Background Image', 'fast-food-joint'),
    'section' => 'fast_food_joint_footer_options',
)));

// Footer Background Attachment
$wp_customize->add_setting(
	'fast_food_joint_footer_image_attachment_setting',
	array(
		'default'=> 'scroll',
		'sanitize_callback' => 'fast_food_joint_sanitize_choices'
	)
);

$wp_customize->add_control(
	'fast_food_joint_footer_image_attachment_setting',
	array(
		'type' => 'select',
		'label' => __('Footer Background Attatchment','fast-food-joint'),
		'choices' => array(
			'fixed' => __('fixed','fast-food-joint'),
			'scroll' => __('scroll','fast-food-joint'),
		),
		'section'=> 'fast_food_joint_footer_options',
  	)
);

//Footer Image Position
$wp_customize->add_setting(
	'fast_food_joint_footer_img_position_setting',
	array(
        'default'			=> 'center center',
		'capability'     	=> 'edit_theme_options',
		'sanitize_callback' => 'fast_food_joint_sanitize_choices',
		
	)
);	

$wp_customize->add_control(
	'fast_food_joint_footer_img_position_setting',
	array(
		'label'   		=> __('Footer Image Position','fast-food-joint'),
	    'section' 		=> 'fast_food_joint_footer_options',
		'type'			=> 'select',
		'choices'       => 
		array(
			'center center'   => __( 'Center', 'fast-food-joint' ),
			'center top'   	  => __( 'Top', 'fast-food-joint' ),
			'center bottom'   => __( 'Bottom', 'fast-food-joint' ),
		) 
	) 
);

$wp_customize->add_setting('footer_text_transform', array(
    'default' => 'capitalize',
    'sanitize_callback' => 'sanitize_text_field',
));

// Add Footer Heading Text Transform Control
$wp_customize->add_control('footer_text_transform', array(
    'label' => __('Footer Heading Text Transform', 'fast-food-joint'),
    'section' => 'fast_food_joint_footer_options',
    'settings' => 'footer_text_transform',
    'type' => 'select',
    'choices' => array(
        'none' => __('None', 'fast-food-joint'),
        'capitalize' => __('Capitalize', 'fast-food-joint'),
        'uppercase' => __('Uppercase', 'fast-food-joint'),
        'lowercase' => __('Lowercase', 'fast-food-joint'),
    ),
));

// Footer Heading Alignment
$wp_customize->add_setting(
	'fast_food_joint_footer_header_align',
	array(
		'default' 			=> 'left',
		'sanitize_callback' => 'sanitize_text_field'
	)
);

$wp_customize->add_control(
	'fast_food_joint_footer_header_align',
	array(
		'label' => __('Footer Heading Alignment ','fast-food-joint'),
		'section' => 'fast_food_joint_footer_options',
		'type'			=> 'select',
		'choices' => 
		array(
			'left' => __('Left','fast-food-joint'),
			'right' => __('Right','fast-food-joint'),
			'center' => __('Center','fast-food-joint'),
		),
	)
);

// Add Separator Custom Control
$wp_customize->add_setting( 'fast_food_joint_copyright_separators', array(
	'sanitize_callback' => 'sanitize_text_field',
) );

$wp_customize->add_control( new Fast_Food_Joint_Separator_Custom_Control( $wp_customize, 'fast_food_joint_copyright_separators', array(
	'label' => __( 'Copyright Settings', 'fast-food-joint' ),
	'section' => 'fast_food_joint_footer_options',
	'settings' => 'fast_food_joint_copyright_separators',
)));

// Copyright Section - Enable Section.
$wp_customize->add_setting(
	'fast_food_joint_enable_copyright_section',
	array(
		'default'           => true,
		'sanitize_callback' => 'fast_food_joint_sanitize_switch',
	)
);

$wp_customize->add_control(
	new Fast_Food_Joint_Toggle_Switch_Custom_Control(
		$wp_customize,
		'fast_food_joint_enable_copyright_section',
		array(
			'label'    => esc_html__( 'Show / Hide Copyright', 'fast-food-joint' ),
			'section'  => 'fast_food_joint_footer_options',
			'settings' => 'fast_food_joint_enable_copyright_section',
		)
	)
);

$wp_customize->add_setting(
	'fast_food_joint_footer_copyright_text',
	array(
		'sanitize_callback' => 'wp_kses_post',
		'transport'         => 'refresh',
	)
);

$wp_customize->add_control(
	'fast_food_joint_footer_copyright_text',
	array(
		'label'    => esc_html__( 'Copyright Text', 'fast-food-joint' ),
		'section'  => 'fast_food_joint_footer_options',
		'settings' => 'fast_food_joint_footer_copyright_text',
		'type'     => 'textarea',
	)
);

//Copyright Alignment
$wp_customize->add_setting(
	'fast_food_joint_footer_bottom_align',
	array(
		'default' 			=> 'center',
		'sanitize_callback' => 'sanitize_text_field'
	)
);

$wp_customize->add_control(
	'fast_food_joint_footer_bottom_align',
	array(
		'label' => __('Copyright Alignment ','fast-food-joint'),
		'section' => 'fast_food_joint_footer_options',
		'type'			=> 'select',
		'choices' => 
		array(
			'left' => __('Left','fast-food-joint'),
			'right' => __('Right','fast-food-joint'),
			'center' => __('Center','fast-food-joint'),
		),
	)
);

//Copyright Font Size
$wp_customize->add_setting( 
	'fast_food_joint_copyright_font_size', 
	array(
		'default'           => 16,
		'sanitize_callback' => 'absint',
	)
);

$wp_customize->add_control( 'fast_food_joint_copyright_font_size', 
	array(
		'type'        => 'number',
		'section'     => 'fast_food_joint_footer_options',
		'label'       => __( 'Copyright Font Size ', 'fast-food-joint' ),
		'input_attrs' => 
		array(
			'min'  => 10,
			'max'  => 100,
			'step' => 1,
		),
	)
);

// Add Separator Custom Control
$wp_customize->add_setting( 'fast_food_joint_scroll_separators', array(
	'sanitize_callback' => 'sanitize_text_field',
) );

$wp_customize->add_control( new Fast_Food_Joint_Separator_Custom_Control( $wp_customize, 'fast_food_joint_scroll_separators', array(
	'label' => __( 'Scroll Top Settings', 'fast-food-joint' ),
	'section' => 'fast_food_joint_footer_options',
	'settings' => 'fast_food_joint_scroll_separators',
)));

// Footer Options - Scroll Top.
$wp_customize->add_setting(
	'fast_food_joint_scroll_top',
	array(
		'sanitize_callback' => 'fast_food_joint_sanitize_switch',
		'default'           => true,
	)
);

$wp_customize->add_control(
	new Fast_Food_Joint_Toggle_Switch_Custom_Control(
		$wp_customize,
		'fast_food_joint_scroll_top',
		array(
			'label'   => esc_html__( 'Enable Scroll Top Button', 'fast-food-joint' ),
			'section' => 'fast_food_joint_footer_options',
		)
	)
);
// icon // 
$wp_customize->add_setting(
	'fast_food_joint_scroll_btn_icon',
	array(
        'default' => 'fas fa-chevron-up',
		'sanitize_callback' => 'sanitize_text_field',
		'capability' => 'edit_theme_options',
		
	)
);	

$wp_customize->add_control(new Fast_Food_Joint_Change_Icon_Control($wp_customize, 
	'fast_food_joint_scroll_btn_icon',
	array(
	    'label'   		=> __('Scroll Top Icon','fast-food-joint'),
	    'section' 		=> 'fast_food_joint_footer_options',
		'iconset' => 'fa',
	))  
);
$wp_customize->add_setting( 'fast_food_joint_scroll_top_position', array(
    'default'           => 'bottom-right',
    'sanitize_callback' => 'fast_food_joint_sanitize_scroll_top_position',
) );

// Add control for Scroll Top Button Position
$wp_customize->add_control( 'fast_food_joint_scroll_top_position', array(
    'label'    => __( 'Scroll Top Button Position', 'fast-food-joint' ),
    'section'  => 'fast_food_joint_footer_options',
    'settings' => 'fast_food_joint_scroll_top_position',
    'type'     => 'select',
    'choices'  => array(
        'bottom-right' => __( 'Bottom Right', 'fast-food-joint' ),
        'bottom-left'  => __( 'Bottom Left', 'fast-food-joint' ),
        'bottom-center'=> __( 'Bottom Center', 'fast-food-joint' ),
    ),
) );

$wp_customize->add_setting( 'fast_food_joint_scroll_top_shape', array(
    'default'           => 'box',
    'sanitize_callback' => 'sanitize_text_field',
) );

$wp_customize->add_control( 'fast_food_joint_scroll_top_shape', array(
    'label'    => __( 'Scroll to Top Button Shape', 'fast-food-joint' ),
    'section'  => 'fast_food_joint_footer_options',
    'settings' => 'fast_food_joint_scroll_top_shape',
    'type'     => 'radio',
    'choices'  => array(
        'box'        => __( 'Box', 'fast-food-joint' ),
        'curved-box' => __( 'Curved Box', 'fast-food-joint' ),
        'circle'     => __( 'Circle', 'fast-food-joint' ),
    ),
) );