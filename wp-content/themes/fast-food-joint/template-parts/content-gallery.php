<?php
/**
 * Template part for displaying Gallery Format
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package fast_food_joint
 */
?>
<?php $fast_food_joint_readmore = get_theme_mod( 'fast_food_joint_readmore_button_text','Read More');?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<div class="mag-post-single">
        <?php
		    // Check if there is a gallery embedded in the post content
		    $fast_food_joint_post_id = get_the_ID(); // Add this line to get the post ID
		    $fast_food_joint__gallery_shortcode = get_post_gallery();

		    if (!empty($fast_food_joint__gallery_shortcode)) {
		        // Display the gallery
		        echo '<div class="embedded-gallery">' . do_shortcode($fast_food_joint__gallery_shortcode) . '</div>';
		    }
		?>
		<div class="mag-post-detail">
			<div class="mag-post-category">
				<?php fast_food_joint_categories_list(); ?>
			</div>
			<?php
			if ( is_singular() ) :
				the_title( '<h1 class="entry-title mag-post-title">', '</h1>' );
			else :
				if ( get_theme_mod( 'fast_food_joint_post_hide_post_heading', true ) ) { 
					the_title( '<h2 class="entry-title mag-post-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' );
			    }
			endif;
			?>
			<div class="mag-post-meta">
				<?php
				fast_food_joint_posted_on();
				fast_food_joint_posted_by();
				fast_food_joint_posted_comments();
				fast_food_joint_posted_time();
				?>
			</div>
			<?php if ( get_theme_mod( 'fast_food_joint_post_hide_post_content', true ) ) { ?>
				<div class="mag-post-excerpt">
					<?php the_excerpt(); ?>
				</div>
		    <?php } ?>
			<?php if ( get_theme_mod( 'fast_food_joint_post_readmore_button', true ) === true ) : ?>
				<div class="mag-post-read-more">
					<a href="<?php the_permalink(); ?>" class="read-more-button">
						<?php if ( ! empty( $fast_food_joint_readmore ) ) { ?> <?php echo esc_html( $fast_food_joint_readmore ); ?> <?php } ?>
						<i class="<?php echo esc_attr( get_theme_mod( 'fast_food_joint_readmore_btn_icon', 'fas fa-chevron-right' ) ); ?>"></i>
					</a>
				</div>
			<?php endif; ?>
		</div>
	</div>

</article><!-- #post-<?php the_ID(); ?> -->