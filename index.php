<?php
/**
 * Home Page Template
 */

// Check if home.php exists and load it
if ( file_exists( get_template_directory() . '/home.php' ) ) {
    load_template( get_template_directory() . '/home.php' );
    return;
}

// Fallback to default index layout
get_header();
?>

<div class="content-wrapper">
    <main class="main-content">
        <?php
        if ( have_posts() ) {
            while ( have_posts() ) {
                the_post();
                ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <header class="entry-header">
                        <h2 class="entry-title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h2>
                        <div class="entry-meta">
                            <span class="posted-on"><?php echo get_the_date(); ?></span>
                        </div>
                    </header>
                    <div class="entry-content">
                        <?php the_excerpt(); ?>
                    </div>
                </article>
                <?php
            }
            the_posts_pagination();
        } else {
            ?>
            <p><?php _e( 'No posts found.', 'replica-tajtimes' ); ?></p>
            <?php
        }
        ?>
    </main>
    
    <aside class="sidebar">
        <?php dynamic_sidebar( 'primary-sidebar' ); ?>
    </aside>
</div>

<?php
get_footer();
