<?php
/**
 * The template part for displaying grid layout
 * @package Fast Food Truck
 * @subpackage fast_food_truck
 * @since 1.0
 */

$fast_food_truck_archive_year  = get_the_time('Y'); 
$fast_food_truck_archive_month = get_the_time('m'); 
$fast_food_truck_archive_day   = get_the_time('d'); 
?>
<?php 
  $fast_food_truck_grid_columns = get_theme_mod('fast_food_truck_grid_columns', '3');
  if ($fast_food_truck_grid_columns == '4') {
    $fast_food_truck_column_class = 'col-lg-3 col-md-6';
  } elseif ($fast_food_truck_grid_columns == '3') {
    $fast_food_truck_column_class = 'col-lg-4 col-md-6';
  }
?>
<div class="<?php echo esc_attr($fast_food_truck_column_class); ?>">
  <article id="post-<?php the_ID(); ?>" <?php post_class('inner-service'); ?>>
    <div class="mainbox gridbox p-4">
      <div class="box-image">
        <?php if( get_theme_mod( 'fast_food_truck_post_featured_image',true) != '') { ?>
          <div class="box-image">
            <?php the_post_thumbnail(); ?>
          </div>
        <?php }?>
      </div>
      <h2><a href="<?php echo esc_url( get_permalink() ); ?>" title="<?php echo the_title_attribute(); ?>"><?php the_title();?><span class="screen-reader-text"><?php the_title(); ?></span></a></h2>
      <?php if( get_theme_mod('fast_food_truck_grid_post_date', true) != '' || get_theme_mod('fast_food_truck_grid_post_author', true) != '' || get_theme_mod('fast_food_truck_grid_post_comment', true) != '' || get_theme_mod('fast_food_truck_grid_post_time', true) != ''){ ?>
        <div class="metabox mb-3">
          <?php if( get_theme_mod( 'fast_food_truck_grid_post_date',true) != '') { ?>
            <span class="entry-date me-1"><i class="<?php echo esc_attr(get_theme_mod('fast_food_truck_grid_post_date_icon','far fa-calendar-alt')); ?> me-1"></i> <a href="<?php echo esc_url( get_day_link( $fast_food_truck_archive_year, $fast_food_truck_archive_month, $fast_food_truck_archive_day)); ?>"><?php echo esc_html( get_the_date() ); ?><span class="screen-reader-text"><?php echo esc_html( get_the_date() ); ?></span></a></span><span class="ms-1"><?php echo esc_html( get_theme_mod('fast_food_truck_grid_post_meta_seperator','|') ); ?></span>
          <?php }?>
          <?php if( get_theme_mod( 'fast_food_truck_grid_post_author',true) != '') { ?>
            <span class="entry-author mx-1"><i class="<?php echo esc_attr(get_theme_mod('fast_food_truck_grid_post_author_icon','fas fa-user')); ?> me-1"></i> <a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' )) ); ?>"><?php the_author(); ?><span class="screen-reader-text"><?php the_title(); ?></span></a></span><span class="ms-1"><?php echo esc_html( get_theme_mod('fast_food_truck_grid_post_meta_seperator','|') ); ?></span>
          <?php }?>
          <?php if( get_theme_mod( 'fast_food_truck_grid_post_comment',true) != '') { ?>
            <span class="entry-comments mx-1"><i class="<?php echo esc_attr(get_theme_mod('fast_food_truck_grid_post_comment_icon','fas fa-comments')); ?> me-1"></i> <?php comments_number( __('0 Comment', 'fast-food-truck'), __('0 Comments', 'fast-food-truck'), __('% Comments', 'fast-food-truck') ); ?></span><span class="ms-1"><?php echo esc_html( get_theme_mod('fast_food_truck_grid_post_meta_seperator','|') ); ?></span>
          <?php }?>
          <?php if( get_theme_mod( 'fast_food_truck_grid_post_time',true) != '') { ?>
            <span class="entry-time mx-1"><i class="<?php echo esc_attr(get_theme_mod('fast_food_truck_grid_post_time_icon','fas fa-clock')); ?> me-1"></i> <?php echo esc_html( get_the_time() ); ?></span>
          <?php }?>
        </div>
      <?php }?>
       <div class="new-text">
				<p>
					<?php $fast_food_truck_theme_lay = get_theme_mod( 'fast_food_truck_grid_post_content','Post Excerpt');
						if($fast_food_truck_theme_lay == 'Post Content'){ ?>
							<?php the_content(); ?>
				    	<?php }
						if($fast_food_truck_theme_lay == 'Post Excerpt'){ ?>
						  <?php $fast_food_truck_excerpt = get_the_excerpt(); echo esc_html( fast_food_truck_string_limit_words( $fast_food_truck_excerpt, esc_attr(get_theme_mod('fast_food_truck_grid_post_excerpt_number','30')))); ?>  <?php echo esc_html( get_theme_mod('fast_food_truck_grid_excerpt_suffix','[...]') ); ?>
					<?php }?>
				</p>
			</div>
      <?php if( get_theme_mod('fast_food_truck_button_text','Read More') != ''){ ?>
        <div class="postbtn mt-4 text-start">
          <a href="<?php the_permalink(); ?>"><?php echo esc_html(get_theme_mod('fast_food_truck_button_text','Read More'));?><span class="screen-reader-text"><?php echo esc_html(get_theme_mod('fast_food_truck_button_text','Read More'));?></span></a>
        </div>
      <?php }?>
    </div>
  </article>
</div>