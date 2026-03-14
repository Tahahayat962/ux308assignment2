<?php
/**
* Wizard
* @package Whizzie
* @since 1.0.0
*/

class Whizzie {
	protected $version = '1.1.0';
	protected $theme_name = '';
	protected $theme_title = '';
	protected $page_slug = '';
	protected $page_title = '';
	protected $config_steps = array();
	public $parent_slug;
	/**
	 * Constructor
	 * @param $config Configuration parameters
	 */
	public function __construct( $config ) {
		$this->set_vars( $config );
		$this->init();
	}

	/**
	 * Set variables based on configuration
	 * @param $config Configuration parameters
	 */
	public function set_vars( $config ) {
		if ( isset( $config['page_slug'] ) ) {
			$this->page_slug = esc_attr( $config['page_slug'] );
		}
		if ( isset( $config['page_title'] ) ) {
			$this->page_title = esc_attr( $config['page_title'] );
		}
		if ( isset( $config['steps'] ) ) {
			$this->config_steps = $config['steps'];
		}

		$current_theme = wp_get_theme();
		$this->theme_title = $current_theme->get( 'Name' );
		$this->theme_name = strtolower( preg_replace( '#[^a-zA-Z]#', '', $current_theme->get( 'Name' ) ) );
		$this->page_slug = apply_filters( $this->theme_name . '_theme_setup_wizard_page_slug', $this->theme_name . '-wizard' );
		$this->parent_slug = apply_filters( $this->theme_name . '_theme_setup_wizard_parent_slug', '' );
	}

	/*** Initialize hooks and actions ***/
	public function init() {
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
		add_action( 'admin_menu', array( $this, 'menu_page' ) );
		add_action( 'wp_ajax_setup_widgets', array( $this, 'setup_widgets' ) );
	}
	
	public function enqueue_scripts() {
		wp_enqueue_style( 'theme-wizard-style', get_template_directory_uri() . '/theme-wizard/assets/css/theme-wizard-style.css');
		wp_register_script( 'theme-wizard-script', get_template_directory_uri() . '/theme-wizard/assets/js/theme-wizard-script.js', array( 'jquery' ));
		wp_localize_script(
			'theme-wizard-script',
			'fast_food_joint_whizzie_params',
			array(
				'ajaxurl' => admin_url( 'admin-ajax.php' ),
				'verify_text' => esc_html( 'verifying', 'fast-food-joint' )
			)
		);
		wp_enqueue_script( 'theme-wizard-script' );
	}

	public function menu_page() {
		add_theme_page( esc_html( $this->page_title ), esc_html( $this->page_title ), 'manage_options', $this->page_slug, array( $this, 'fast_food_joint_setup_wizard' ) );
	}

	/*** Display the wizard page content ***/
	public function wizard_page() { ?>
		<div class="main-wrap">
			<div class="card whizzie-wrap">
				<ul class="whizzie-menu">
					<?php foreach ( $this->get_steps() as $step ) : ?>
						<li data-step="<?php echo esc_attr( $step['id'] ); ?>" class="step step-<?php echo esc_attr( $step['id'] ); ?>">

							<h2><?php echo esc_html( $step['title'] ); ?></h2>

							<?php
							$content = call_user_func( array( $this, $step['view'] ) );
							?>

							<?php if ( isset( $content['summary'] ) ) : ?>
								<div class="summary">
									<?php echo wp_kses_post( $content['summary'] ); ?>
								</div>
							<?php endif; ?>

							<?php if ( isset( $content['detail'] ) ) : ?>
								<p>
									<a href="#" class="more-info">
										<?php esc_html_e( 'More Info', 'fast-food-joint' ); ?>
									</a>
								</p>
								<div class="detail">
									<?php echo wp_kses_post( $content['detail'] ); ?>
								</div>
							<?php endif; ?>

							<?php if ( ! empty( $step['button_text'] ) ) : ?>
								<div class="button-wrap">

									<?php if ( ! get_option( 'is-demo-imported' ) ) : ?>

										<a href="#"
										class="button button-primary do-it"
										data-callback="<?php echo esc_attr( $step['callback'] ); ?>"
										data-step="<?php echo esc_attr( $step['id'] ); ?>">
											<?php echo esc_html( $step['button_text'] ); ?>
										</a>

									<?php else : ?>

										<a target="_blank"
										href="<?php echo esc_url( home_url() ); ?>"
										class="button button-primary"
										style="font-size:20px;font-weight:600;">
											<?php esc_html_e( 'Visit Site', 'fast-food-joint' ); ?>
										</a>

									<?php endif; ?>

								</div>
							<?php endif; ?>

						</li>
					<?php endforeach; ?>
				</ul>
				<div class="step-loading">
					<span class="spinner"></span>
				</div>
			</div>
		</div>
	<?php }


	/*** Setup wizard page content and options ***/
	public function fast_food_joint_setup_wizard() { ?>
		<div class="wrapper-info get-stared-page-wrap">
			<div class="tab-sec theme-option-tab">
				<div id="demo_offer" class="tabcontent">
					<?php $this->wizard_page(); ?>
				</div>
			</div>
		</div>
	<?php }

	/**
	 * Get the steps for the wizard
	 * @return array
	 */
	public function get_steps() {
		$steps = array(
			'intro' => array(
				'id' => 'intro',
				'title' => __( 'Welcome to ', 'fast-food-joint' ) . $this->theme_title,
				'view' => 'get_step_intro',
				'callback' => 'do_next_step',
				'button_text' => __( 'Start Now', 'fast-food-joint' ),
				'can_skip' => false
			),
			'widgets' => array(
				'id' => 'widgets',
				'title' => __( 'Demo Importer', 'fast-food-joint' ),
				'view' => 'get_step_widgets',
				'callback' => 'install_widgets',
				'button_text' => __( 'Import Demo', 'fast-food-joint' ),
				'can_skip' => true
			),
			'done' => array(
				'id' => 'done',
				'title' => __( 'All Done', 'fast-food-joint' ),
				'view' => 'get_step_done'
			)
		);

		return $steps;
	}

	/*** Display the content for the intro step ***/
	public function get_step_intro() { ?>
		<div class="summary">
			<p style="text-align: center;"><?php esc_html_e( 'Thank you for choosing our theme! We are excited to help you get started with your new website.', 'fast-food-joint' ); ?></p>
			<p style="text-align: center;"><?php esc_html_e( 'This section will guide you through setting up and customizing the theme. You can follow the steps to import demo content or adjust settings at any time to make the website look and work the way you want.', 'fast-food-joint' ); ?></p>
		</div>
	<?php }

	/*** Display the content for the widgets step ***/
	public function get_step_widgets() { ?>
		<div class="summary">
			<p><?php esc_html_e('To get started, use the button below to import demo content and add widgets to your site. After installation, you can manage settings and customize your site using the Customizer. Enjoy your new theme!', 'fast-food-joint'); ?></p>
		</div>
	<?php }

	/*** Display the content for the final step ***/
	public function get_step_done() { ?>
		<div id="aster-demo-setup-guid">
			<div class="aster-setup-menu">
				<h3><?php esc_html_e('Setup Navigation Menu','fast-food-joint'); ?></h3>
				<p><?php esc_html_e('Follow the following Steps to Setup Menu','fast-food-joint'); ?></p>
				<h4><?php esc_html_e('A) Create Pages','fast-food-joint'); ?></h4>
				<ol>
					<li><?php esc_html_e('Go to Dashboard >> Pages >> Add New','fast-food-joint'); ?></li>
					<li><?php esc_html_e('Enter Page Details And Save Changes','fast-food-joint'); ?></li>
				</ol>
				<h4><?php esc_html_e('B) Add Pages To Menu','fast-food-joint'); ?></h4>
				<ol>
					<li><?php esc_html_e('Go to Dashboard >> Appearance >> Menu','fast-food-joint'); ?></li>
					<li><?php esc_html_e('Click On The Create Menu Option','fast-food-joint'); ?></li>
					<li><?php esc_html_e('Select The Pages And Click On The Add to Menu Button','fast-food-joint'); ?></li>
					<li><?php esc_html_e('Select Primary Menu From The Menu Setting','fast-food-joint'); ?></li>
					<li><?php esc_html_e('Click On The Save Menu Button','fast-food-joint'); ?></li>
				</ol>
			</div>
			<div class="aster-setup-widget">
				<h3><?php esc_html_e('Setup Footer Widgets','fast-food-joint'); ?></h3>
				<p><?php esc_html_e('Follow the following Steps to Setup Footer Widgets','fast-food-joint'); ?></p>
				<ol>
					<li><?php esc_html_e('Go to Dashboard >> Appearance >> Widgets','fast-food-joint'); ?></li>
					<li><?php esc_html_e('Drag And Add The Widgets In The Footer Columns','fast-food-joint'); ?></li>
				</ol>
			</div>
			<div style="display:flex; flex-wrap: wrap; justify-content: center; margin-top: 20px; gap:20px">
				<div class="aster-setup-finish">
					<a target="_blank" href="<?php echo esc_url(home_url()); ?>" class="button button-primary">Visit Site</a>
				</div>
				<div class="aster-setup-finish">
					<a target="_blank" href="<?php echo esc_url( admin_url('customize.php') ); ?>" class="button button-primary">Customize Your Demo</a>
				</div>
				<div class="aster-setup-finish">
					<a target="_blank" href="<?php echo esc_url( admin_url('themes.php?page=fast-food-joint-getting-started') ); ?>" class="button button-primary">Dashboard</a>
				</div>
			</div>
		</div>
	<?php }


	/***------------------------------------------------- Imports the Demo Content* @since 1.1.0 ----------------------------------------------****/


	//                      ------------- MENUS -----------------                    //

	public function fast_food_joint_customizer_primary_menu(){

		// ------- Create Primary Menu --------
		$fast_food_joint_menuname = $fast_food_joint_themename . 'Main Menu';
		$fast_food_joint_bpmenulocation = 'primary';
		$fast_food_joint_menu_exists = wp_get_nav_menu_object( $fast_food_joint_menuname );

		if( !$fast_food_joint_menu_exists){
			$fast_food_joint_menu_id = wp_create_nav_menu($fast_food_joint_menuname);
			$fast_food_joint_parent_item = 
			wp_update_nav_menu_item($fast_food_joint_menu_id, 0, array(
				'menu-item-title' =>  __('Home','fast-food-joint'),
				'menu-item-classes' => 'home',
				'menu-item-url' => home_url( '/' ),
				'menu-item-status' => 'publish'));

			wp_update_nav_menu_item($fast_food_joint_menu_id, 0, array(
				'menu-item-title' =>  __('About','fast-food-joint'),
				'menu-item-classes' => 'about',
				'menu-item-url' => get_permalink(get_page_by_title('About')),
				'menu-item-status' => 'publish'));

			wp_update_nav_menu_item($fast_food_joint_menu_id, 0, array(
				'menu-item-title' =>  __('Menu','fast-food-joint'),
				'menu-item-classes' => 'menu',
				'menu-item-url' => get_permalink(get_page_by_title('Menu')),
				'menu-item-status' => 'publish'));

			wp_update_nav_menu_item($fast_food_joint_menu_id, 0, array(
				'menu-item-title'   => __('Blogs', 'fast-food-joint'),
				'menu-item-classes' => 'blog',
				'menu-item-url'     => get_permalink(get_page_by_title('Blogs')),
				'menu-item-status'  => 'publish'
			));

			wp_update_nav_menu_item($fast_food_joint_menu_id, 0, array(
				'menu-item-title'   => __('Contact', 'fast-food-joint'),
				'menu-item-classes' => 'contact',
				'menu-item-url'     => get_permalink(get_page_by_title('Contact')),
				'menu-item-status'  => 'publish'
			));
			
			if( !has_nav_menu( $fast_food_joint_bpmenulocation ) ){
				$locations = get_theme_mod('nav_menu_locations');
				$locations[$fast_food_joint_bpmenulocation] = $fast_food_joint_menu_id;
				set_theme_mod( 'nav_menu_locations', $locations );
			}
		}
	}

	public function setup_widgets() {

		// Create a front page and assigned the template
		$fast_food_joint_home_title = 'Home';
		$fast_food_joint_home_check = get_page_by_title($fast_food_joint_home_title);
		$fast_food_joint_home = array(
			'post_type' => 'page',
			'post_title' => $fast_food_joint_home_title,
			'post_status' => 'publish',
			'post_author' => 1,
			'post_slug' => 'home'
		);
		$fast_food_joint_home_id = wp_insert_post($fast_food_joint_home);

		//Set the static front page
		$fast_food_joint_home = get_page_by_title( 'Home' );
		update_option( 'page_on_front', $fast_food_joint_home->ID );
		update_option( 'show_on_front', 'page' );


		// Create a posts page and assigned the template
		$fast_food_joint_blog_title = 'About';
		$fast_food_joint_blog = get_page_by_title($fast_food_joint_blog_title);

		if (!$fast_food_joint_blog) {
			$fast_food_joint_blog = array(
				'post_type' => 'page',
				'post_title' => $fast_food_joint_blog_title,
				'post_content' => '<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry standard dummy text ever since the 1500, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960 with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>',
				'post_author' => 1,
				'post_name' => 'about'
			);
			$fast_food_joint_blog_id = wp_insert_post($fast_food_joint_blog);

			if (is_wp_error($fast_food_joint_blog_id)) {
				// Handle error
			}
		} else {
			$fast_food_joint_blog_id = $fast_food_joint_blog->ID;
		}
		// Set the posts page
		update_option('page_for_posts', $fast_food_joint_blog_id);

		// Create a posts page and assigned the template
		$fast_food_joint_blog_title = 'Menu';
		$fast_food_joint_blog = get_page_by_title($fast_food_joint_blog_title);

		if (!$fast_food_joint_blog) {
			$fast_food_joint_blog = array(
				'post_type' => 'page',
				'post_title' => $fast_food_joint_blog_title,
				'post_content' => '<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry standard dummy text ever since the 1500, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960 with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>',
				'post_author' => 1,
				'post_name' => 'menu'
			);
			$fast_food_joint_blog_id = wp_insert_post($fast_food_joint_blog);

			if (is_wp_error($fast_food_joint_blog_id)) {
				// Handle error
			}
		} else {
			$fast_food_joint_blog_id = $fast_food_joint_blog->ID;
		}
		// Set the posts page
		update_option('page_for_posts', $fast_food_joint_blog_id);

		// Create a posts page and assigned the template
		$fast_food_joint_blog_title = 'Blogs';
		$fast_food_joint_blog = get_page_by_title($fast_food_joint_blog_title);

		if (!$fast_food_joint_blog) {
			$fast_food_joint_blog = array(
				'post_type' => 'page',
				'post_title' => $fast_food_joint_blog_title,
				'post_content' => '<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry standard dummy text ever since the 1500, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960 with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>',
				'post_author' => 1,
				'post_name' => 'blog'
			);
			$fast_food_joint_blog_id = wp_insert_post($fast_food_joint_blog);

			if (is_wp_error($fast_food_joint_blog_id)) {
				// Handle error
			}
		} else {
			$fast_food_joint_blog_id = $fast_food_joint_blog->ID;
		}
		// Set the posts page
		update_option('page_for_posts', $fast_food_joint_blog_id);

		// Create a Women and assigned the template
		$fast_food_joint_gallery_title = 'Contact';
		$fast_food_joint_gallery_check = get_page_by_title($fast_food_joint_gallery_title);
		$fast_food_joint_gallery = array(
			'post_type' => 'page',
			'post_title' => $fast_food_joint_gallery_title,
			'post_content' => '<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry standard dummy text ever since the 1500, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960 with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>',
			'post_status' => 'publish',
			'post_author' => 1,
			'post_slug' => 'blog'
		);
		$fast_food_joint_gallery_id = wp_insert_post($fast_food_joint_gallery);

		// ------------------------------------------ Header Section --------------------------------------

		set_theme_mod( 'fast_food_joint_email_topbar_text', 'Welcome To Our Fast Food Store');
		set_theme_mod( 'fast_food_joint_phone_topbar_address', 'info@example.com');
		set_theme_mod( 'fast_food_joint_email_topbar_address', 'Road-02, Block-D, West London City');
		set_theme_mod( 'fast_food_joint_topheader_button_url', '#');
		set_theme_mod( 'fast_food_joint_topheader_button_text', 'Order Now');

		// ---------------------------------------- Slider --------------------------------------------------- //
			set_theme_mod( 'fast_food_joint_enable_banner_section', true);
			for($i=1; $i<=3; $i++) {
				set_theme_mod('fast_food_joint_banner_button_label_','View Offer');
			}
				// Create categories if not already created
			$fast_food_joint_category_slider = wp_create_category('Slider');
			

			// Array of categories to assign to each set of posts
			$fast_food_joint_categories = array($fast_food_joint_category_slider);

			// Loop to create posts
			for ($i = 1; $i <= 3; $i++) {
				$title = array(
					'Hot and Delicious Burger in the Town',
					'Sizzling and Juicy Burgers for Every Bite',
					'Freshly Grilled Burgers, Just for You',
				);

				// Determine category and post index to use for title
				$category_index = ($i <= 3) ? 0 : 1; // First 3 for Slider, next 3 for Blog
				$post_title = $title[$i - 1]; // Adjust for zero-based index in title array

				// Create post object
				$my_post = array(
					'post_title'    => wp_strip_all_tags($post_title),
					'post_content'  => 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s ',
					'post_status'   => 'publish',
					'post_type'     => 'post',
					'post_category' => array($fast_food_joint_categories[$category_index]), // Assign Slider to first 3, Blog to next 3
				);

				// Insert the post into the database
				$post_id = wp_insert_post($my_post);

				// Determine the category and set image URLs based on category
				if ($category_index === 0) { // Slider category
					$fast_food_joint_image_url = get_template_directory_uri() . '/resource/img/slider' . $i . '.png';
					$fast_food_joint_image_name = 'slider' . $i . '.png';
				}

				$fast_food_joint_upload_dir = wp_upload_dir();
				$fast_food_joint_image_data = file_get_contents($fast_food_joint_image_url);
				$fast_food_joint_unique_file_name = wp_unique_filename($fast_food_joint_upload_dir['path'], $fast_food_joint_image_name);
				$filename = basename($fast_food_joint_unique_file_name);

				if (wp_mkdir_p($fast_food_joint_upload_dir['path'])) {
					$file = $fast_food_joint_upload_dir['path'] . '/' . $filename;
				} else {
					$file = $fast_food_joint_upload_dir['basedir'] . '/' . $filename;
				}

				if ( ! function_exists( 'WP_Filesystem' ) ) {
				    require_once( ABSPATH . 'wp-admin/includes/file.php' );
				}

				WP_Filesystem();
				global $wp_filesystem;

				if ( ! $wp_filesystem->put_contents( $file, $fast_food_joint_image_data, FS_CHMOD_FILE ) ) {
				    wp_die( 'Error saving file!' );
				}

				$wp_filetype = wp_check_filetype($filename, null);
				$attachment = array(
					'post_mime_type' => $wp_filetype['type'],
					'post_title'     => sanitize_file_name($filename),
					'post_content'   => '',
					'post_status'    => 'inherit'
				);

				$fast_food_joint_attach_id = wp_insert_attachment($attachment, $file, $post_id);

				require_once(ABSPATH . 'wp-admin/includes/image.php');

				$fast_food_joint_attach_data = wp_generate_attachment_metadata($fast_food_joint_attach_id, $file);
				wp_update_attachment_metadata($fast_food_joint_attach_id, $fast_food_joint_attach_data);
				set_post_thumbnail($post_id, $fast_food_joint_attach_id);
			}


		// ---------------------------------------- About Us --------------------------------------------------- //	

			set_theme_mod( 'fast_food_joint_enable_about_section', true);
			set_theme_mod('fast_food_joint_about_us_left_heading','What We Do');
			set_theme_mod('fast_food_joint_about_us_left_text','Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Lorem ipsum dolor sit amet, consectetur adipiscing et enim ad minim veniam.');
			set_theme_mod('fast_food_joint_about_button_link_','#');
			set_theme_mod('fast_food_joint_about_button_label_','More About Us');



		// ---------------------------------------- Related post_tag --------------------------------------------------- //	
		
			set_theme_mod('fast_food_joint_post_related_post_label','Related Posts');
			set_theme_mod('fast_food_joint_related_posts_count','3');

		$this->fast_food_joint_customizer_primary_menu();
		update_option('is-demo-imported', true);
	}
}