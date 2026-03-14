<?php

/**
 * Template part for displaying Video Format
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
			// Get the post ID
			$fast_food_joint_post_id = get_the_ID();

			// Check if there are videos embedded in the post content
			$fast_food_joint_post = get_post($fast_food_joint_post_id);
			$fast_food_joint_content = do_shortcode(apply_filters('the_content', $fast_food_joint_post->post_content));
			$fast_food_joint_embeds = get_media_embedded_in_content($fast_food_joint_content);

			if (!empty($fast_food_joint_embeds)) {
			    // Loop through embedded media and display videos
			    foreach ($fast_food_joint_embeds as $fast_food_joint_embed) {
			        // Check if the embed code contains a video tag or specific video providers like YouTube or Vimeo
			        if (strpos($fast_food_joint_embed, 'video') !== false || strpos($fast_food_joint_embed, 'youtube') !== false || strpos($fast_food_joint_embed, 'vimeo') !== false || strpos($fast_food_joint_embed, 'dailymotion') !== false || strpos($fast_food_joint_embed, 'vine') !== false || strpos($fast_food_joint_embed, 'wordPress.tv') !== false || strpos($fast_food_joint_embed, 'hulu') !== false) {
			            ?>
			            <div class="custom-embedded-video">
			                <div class="video-container">
			                    <?php echo $fast_food_joint_embed; ?>
			                </div>
			                <div class="video-comments">
			                    <?php
			                    // Add your comments section here
			                    comments_template(); // This will include the default WordPress comments template
			                    ?>
			                </div>
			            </div>
			            <?php
			        }
			    }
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
			<div class="mag-post-read-more">
				<a href="<?php the_permalink(); ?>" class="read-more-button">
					<?php esc_html_e( 'Read More', 'fast-food-joint' ); ?>
					<span class="dashicons dashicons-arrow-right"></span>
				</a>
			</div>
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