<?php
/**
 * 404 Error Page Template
 */
get_header();
?>

<div class="content-wrapper">
    <main class="main-content">
        <div style="text-align: center; padding: 60px 20px; background-color: var(--bg-secondary); border-radius: 8px; margin-bottom: 40px;">
            <h1 style="font-size: 48px; margin-bottom: 20px; color: var(--primary-color);">404</h1>
            <h2 style="font-size: 28px; margin-bottom: 20px;">
                <?php _e( 'Page Not Found', 'replica-tajtimes' ); ?>
            </h2>
            <p style="font-size: 18px; margin-bottom: 30px; color: var(--text-secondary);">
                <?php _e( 'The page you are looking for could not be found.', 'replica-tajtimes' ); ?>
            </p>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="read-more" style="font-size: 16px; padding: 10px 20px;">
                <?php _e( 'Go Back Home', 'replica-tajtimes' ); ?>
            </a>
        </div>

        <div>
            <h3><?php _e( 'Recent Posts', 'replica-tajtimes' ); ?></h3>
            <?php
            $recent_posts = new WP_Query( array(
                'posts_per_page' => 5,
                'post_status'    => 'publish',
            ) );

            if ( $recent_posts->have_posts() ) {
                while ( $recent_posts->have_posts() ) {
                    $recent_posts->the_post();
                    
                    $categories = get_the_category();
                    $category_name = ! empty( $categories ) ? $categories[0]->name : __( 'Uncategorized', 'replica-tajtimes' );
                    ?>
                    <article class="post">
                        <?php
                        if ( has_post_thumbnail() ) {
                            ?>
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail( 'medium_large', array( 'class' => 'post-image' ) ); ?>
                            </a>
                            <?php
                        }
                        ?>
                        <div class="post-content">
                            <span class="post-category"><?php echo esc_html( $category_name ); ?></span>
                            
                            <h2 class="post-title">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </h2>

                            <div class="post-meta">
                                <span class="post-date">
                                    <?php echo esc_html( get_the_date( 'Y-m-d' ) ); ?>
                                </span>
                            </div>

                            <div class="post-excerpt">
                                <?php the_excerpt(); ?>
                            </div>

                            <div class="post-footer">
                                <a href="<?php the_permalink(); ?>" class="read-more">
                                    <?php _e( 'Read More →', 'replica-tajtimes' ); ?>
                                </a>
                            </div>
                        </div>
                    </article>
                    <?php
                }
                wp_reset_postdata();
            }
            ?>
        </div>
    </main>

    <aside class="sidebar">
        <?php
        if ( is_active_sidebar( 'primary-sidebar' ) ) {
            dynamic_sidebar( 'primary-sidebar' );
        }
        ?>
    </aside>
</div><!-- .content-wrapper -->

<?php
get_footer();
?>
