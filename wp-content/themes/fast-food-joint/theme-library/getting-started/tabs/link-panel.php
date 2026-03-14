<?php
/**
 * Right Buttons Panel.
 *
 * @package fast_food_joint
 */
?>
<div class="panel-right">
	<div class="pro-btn theme-btn">
		<div class="screenshot">
			<img src="<?php echo esc_url(get_template_directory_uri()) .'/theme-library/getting-started/images/pro-screenshot.png'; ?>" />
		</div>
		<br>
		<div class="theme-info">
			<h3><?php esc_html_e( 'Food Joint WordPress Theme', 'fast-food-joint' ); ?></h3>
			<div class="theme-price">
				<span class="price-text"><?php esc_html_e( 'Price:', 'fast-food-joint' ); ?></h6>
				<del><?php esc_html_e( '$49', 'fast-food-joint' ); ?></del>
				<span><?php esc_html_e( '$39', 'fast-food-joint' ); ?></span>
			</div>
			<div class="panelbutton">
				<a class="button button-primary" href="<?php echo esc_url( FAST_FOOD_JOINT_PREMIUM_PAGE ); ?>" title="<?php esc_attr_e( 'Go Pro', 'fast-food-joint' ); ?>" target="_blank"><?php esc_html_e( 'Try Premium', 'fast-food-joint' ); ?></a>

				<a class="button button-primary" href="<?php echo esc_url( FAST_FOOD_JOINT_PRO_DEMO ); ?>" title="<?php esc_attr_e( 'Live Demo', 'fast-food-joint' ); ?>" target="_blank"><?php esc_html_e( 'Live Demo', 'fast-food-joint' ); ?></a>
			</div>
			<a class="button button-primary pro-doc" href="<?php echo esc_url( FAST_FOOD_JOINT_PREMIUM_DOCUMENTATION ); ?>" title="<?php esc_attr_e( 'Pro Documentation', 'fast-food-joint' ); ?>" target="_blank"><?php esc_html_e( 'Pro Documentation', 'fast-food-joint' ); ?></a>
		</div>
	</div>
	<div class="pro-btn bundle-btn">
		<div class="bundle-img">
			<img src="<?php echo esc_url(get_template_directory_uri()) .'/theme-library/getting-started/images/bundle.png'; ?>" />
		</div>
		<br>
		<h3><?php esc_html_e( 'WP Theme Bundle', 'fast-food-joint' ); ?></h3>
		<p><?php esc_html_e( 'Get access to a collection of premium WordPress themes in one bundle. Enjoy effortless website building, full customization, and dedicated customer support for a smooth, professional web experience.', 'fast-food-joint' ); ?></p>
		<a class="button button-primary" href="<?php echo esc_url( FAST_FOOD_JOINT_BUNDLE_PAGE ); ?>" title="<?php esc_attr_e( 'Go Pro', 'fast-food-joint' ); ?>" target="_blank">
            <?php esc_html_e( 'Exclusive Theme Bundle - $79', 'fast-food-joint' ); ?>
        </a>
	</div>
</div>