<?php
/**
 * The template for displaying the footer.
 * @package Fast Food Truck
 */
?>
<?php if( get_theme_mod( 'fast_food_truck_hide_show_scroll',true) != '' || get_theme_mod( 'golf_landscape_display_scroll',true) != ''){ ?>
    <?php $fast_food_truck_theme_lay = get_theme_mod( 'fast_food_truck_footer_options','Right');
    if($fast_food_truck_theme_lay == 'Left align'){ ?>
        <a href="#" id="scrollbutton" class="left"><i class="<?php echo esc_attr(get_theme_mod('fast_food_truck_back_to_top_icon','fas fa-long-arrow-alt-up')); ?>"></i><span class="screen-reader-text"><?php esc_html_e( 'Back to Top', 'fast-food-truck' ); ?></span></a>
    <?php }else if($fast_food_truck_theme_lay == 'Center align'){ ?>
        <a href="#" id="scrollbutton" class="center"><i class="<?php echo esc_attr(get_theme_mod('fast_food_truck_back_to_top_icon','fas fa-long-arrow-alt-up')); ?>"></i><span class="screen-reader-text"><?php esc_html_e( 'Back to Top', 'fast-food-truck' ); ?></span></a>
    <?php }else{ ?>
        <a href="#" id="scrollbutton"><i class="<?php echo esc_attr(get_theme_mod('fast_food_truck_back_to_top_icon','fas fa-long-arrow-alt-up')); ?>"></i><span class="screen-reader-text"><?php esc_html_e( 'Back to Top', 'fast-food-truck' ); ?></span></a>
    <?php }?>
<?php }?>
<footer role="contentinfo">
    <?php if( get_theme_mod( 'fast_food_truck_footer_hide',true) != '') { ?>

    <?php //Set widget areas classes based on user choice
        $fast_food_truck_widget_areas = get_theme_mod('fast_food_truck_footer_widget_areas', '4');
        if ($fast_food_truck_widget_areas == '3') {
            $fast_food_truck_cols = 'col-lg-4 col-md-6 col-sm-12';
        } elseif ($fast_food_truck_widget_areas == '4') {
            $fast_food_truck_cols = 'col-lg-3 col-md-6 col-sm-12';
        } elseif ($fast_food_truck_widget_areas == '2') {
            $fast_food_truck_cols = 'col-md-6 col-sm-12';
        } else {
            $fast_food_truck_cols = 'col-md-12 col-sm-12';
        }
    ?>
    
    <aside id="sidebar-footer" class="footer-wp" role="complementary">
        <div class="container">
            <div class="row">

                <div class="<?php echo esc_attr($fast_food_truck_cols); ?> footer-block wow zoomIn">
                    <?php if (is_active_sidebar('footer-1')) : ?>
                        <?php dynamic_sidebar('footer-1'); ?>
                    <?php else : ?>
                        <aside id="search" class="widget pb-3" role="complementary" aria-label="<?php esc_attr_e('footer1', 'fast-food-truck'); ?>">
                            <h3 class="widget-title"><?php esc_html_e( 'Search', 'fast-food-truck' ); ?></h3>
                            <?php get_search_form(); ?>
                        </aside>
                    <?php endif; ?>
                </div>

                <div class="<?php echo esc_attr($fast_food_truck_cols); ?> footer-block wow zoomIn">
                    <?php if (is_active_sidebar('footer-2')) : ?>
                        <?php dynamic_sidebar('footer-2'); ?>
                    <?php else : ?>
                        <aside id="archives" class="widget pb-3" role="complementary" aria-label="<?php esc_attr_e('footer2', 'fast-food-truck'); ?>">
                            <h3 class="widget-title"><?php esc_html_e( 'Archives', 'fast-food-truck' ); ?></h3>
                            <ul>
                                <?php wp_get_archives( array( 'type' => 'monthly' ) ); ?>
                            </ul>
                        </aside>
                    <?php endif; ?>
                </div>

                <div class="<?php echo esc_attr($fast_food_truck_cols); ?> footer-block wow zoomIn">
                    <?php if (is_active_sidebar('footer-3')) : ?>
                        <?php dynamic_sidebar('footer-3'); ?>
                    <?php else : ?>
                        <aside id="meta" class="widget pb-3" role="complementary" aria-label="<?php esc_attr_e('footer3', 'fast-food-truck'); ?>">
                            <h3 class="widget-title"><?php esc_html_e( 'Meta', 'fast-food-truck' ); ?></h3>
                            <ul>
                                <?php wp_register(); ?>
                                <li><?php wp_loginout(); ?></li>
                                <?php wp_meta(); ?>
                            </ul>
                        </aside>
                    <?php endif; ?>
                </div>

                <div class="<?php echo esc_attr($fast_food_truck_cols); ?> footer-block wow zoomIn">
                    <?php if (is_active_sidebar('footer-4')) : ?>
                        <?php dynamic_sidebar('footer-4'); ?>
                    <?php else : ?>
                        <aside id="categories" class="widget pb-3" role="complementary" aria-label="<?php esc_attr_e('footer4', 'fast-food-truck'); ?>">
                            <h3 class="widget-title"><?php esc_html_e( 'Categories', 'fast-food-truck' ); ?></h3>
                            <ul>
                                <?php wp_list_categories('title_li=');  ?>
                            </ul>
                        </aside>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </aside>
    <?php }?>
    <?php
    $sticky_class = get_theme_mod('fast_food_truck_copyright_sticky', false)
        ? ' copyright-sticky'
        : ' close-sticky'; ?>
    <div class="footer<?php echo esc_attr( $sticky_class ); ?>">
    <?php if( get_theme_mod( 'fast_food_truck_copyright_hide',true) != '') { ?>
        <div class="copyright-wrapper py-3 px-0">
            <div class="container">
            <p><?php fast_food_truck_credit(); ?> <?php echo esc_html(get_theme_mod('fast_food_truck_footer_copy',__('By Buywptemplate','fast-food-truck'))); ?></p>
            <?php if( get_theme_mod( 'fast_food_truck_footer_social_hide', false) != '') { ?>
                <div class="socialicons mt-2">
                    <?php if ( get_theme_mod('fast_food_truck_footer_facebook_url','') != "" ) {?>
                        <a target="_blank" href="<?php echo esc_attr( get_theme_mod('fast_food_truck_footer_facebook_url','' )); ?>"><i class="<?php echo esc_attr(get_theme_mod('fast_food_truck_footer_facebook_icon','fab fa-facebook-f')); ?>"></i><span class="screen-reader-text"><?php esc_html__('Facebook', 'fast-food-truck'); ?></span></a>
                    <?php }?>
                    <?php if ( get_theme_mod('fast_food_truck_footer_twitter_url','') != "" ) {?>
                        <a target="_blank" href="<?php echo esc_attr( get_theme_mod('fast_food_truck_footer_twitter_url','' )); ?>"><i class="<?php echo esc_attr(get_theme_mod('fast_food_truck_footer_twitter_icon','fab fa-twitter')); ?>"></i><span class="screen-reader-text"><?php esc_html__('Twitter', 'fast-food-truck'); ?></span></a>
                    <?php }?>
                    <?php if ( get_theme_mod('fast_food_truck_footer_youtube_url','') != "" ) {?>
                        <a target="_blank" href="<?php echo esc_attr( get_theme_mod('fast_food_truck_footer_youtube_url','' )); ?>"><i class="<?php echo esc_attr(get_theme_mod('fast_food_truck_footer_youtube_icon','fa-brands fa-youtube')); ?>"></i><span class="screen-reader-text"><?php esc_html__('Youtube', 'fast-food-truck'); ?></span></a>
                    <?php }?>
                    <?php if ( get_theme_mod('fast_food_truck_footer_vimeo_url','') != "" ) {?>
                        <a target="_blank" href="<?php echo esc_attr( get_theme_mod('fast_food_truck_footer_vimeo_url','' )); ?>"><i class="<?php echo esc_attr(get_theme_mod('fast_food_truck_footer_vimeo_icon','fa-brands fa-vimeo-v')); ?>"></i><span class="screen-reader-text"><?php esc_html__('Vimeo', 'fast-food-truck'); ?></span></a>
                    <?php }?>              
                </div>  
            <?php }?> 
            </div>
            <div class="clear"></div>
        </div>
    <?php }?>
</footer>
<?php if(get_theme_mod('fast_food_truck_progress_bar', false )== true): ?>
    <div id="fast_food_truck_elemento_progress_bar" class="top"></div>
<?php endif; ?>  
<?php wp_footer(); ?>
</body>
</html>
