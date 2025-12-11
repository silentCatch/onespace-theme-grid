<?php
/**
 * Home Page Template with Custom Layout
 */
get_header();
?>

<div class="homepage-wrapper">
    <!-- Content Area -->
    <div class="content-area">
        
        <!-- ROW 1: Featured Post + 4 Cards -->
        <div class="row-featured-cards">
            <!-- Featured Post Left -->
            <?php
            $r1_type = get_theme_mod( 'replica_row1_featured_type', 'latest' );
            $r1_cat  = get_theme_mod( 'replica_row1_featured_category', 0 );
            $r1_id   = get_theme_mod( 'replica_row1_featured_id', 0 );
            $r1_args = replica_tajtimes_build_query( $r1_type, 1, $r1_cat, $r1_id ? (string) $r1_id : '' );
            $row1_featured = new WP_Query( $r1_args );
            if ( $row1_featured->have_posts() ) {
                while ( $row1_featured->have_posts() ) {
                    $row1_featured->the_post();
                    $categories = get_the_category();
                    $cat_name = ! empty( $categories ) ? $categories[0]->name : 'Uncategorized';
                    ?>
                    <article class="featured-post-large">
                        <?php if ( has_post_thumbnail() ) { ?>
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail( 'medium_large', array( 'class' => 'featured-post-large-image' ) ); ?>
                            </a>
                        <?php } ?>
                        <div class="featured-post-large-content">
                            <div>
                                <span class="featured-post-large-category"><?php echo esc_html( $cat_name ); ?></span>
                                <h2 class="featured-post-large-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h2>
                            </div>
                            <div class="featured-post-large-date"><?php echo get_the_date( 'Y-m-d' ); ?></div>
                        </div>
                    </article>
                    <?php
                }
                wp_reset_postdata();
            }
            ?>

            <!-- 4 Cards Right -->
            <div class="cards-column-4">
                <?php
                $r1c_type = get_theme_mod( 'replica_row1_cards_type', 'latest' );
                $r1c_cat  = get_theme_mod( 'replica_row1_cards_category', 0 );
                $r1c_ids  = get_theme_mod( 'replica_row1_cards_ids', '' );
                $r1c_cnt  = get_theme_mod( 'replica_row1_cards_count', 4 );
                $row1_cards = new WP_Query( replica_tajtimes_build_query( $r1c_type, $r1c_cnt, $r1c_cat, $r1c_ids ) );
                if ( $row1_cards->have_posts() ) {
                    while ( $row1_cards->have_posts() ) {
                        $row1_cards->the_post();
                        $categories = get_the_category();
                        $cat_name = ! empty( $categories ) ? $categories[0]->name : 'Uncategorized';
                        ?>
                        <article class="card-image-title">
                            <?php if ( has_post_thumbnail() ) { ?>
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail( 'thumbnail', array( 'class' => 'card-image-title-img' ) ); ?>
                                </a>
                            <?php } ?>
                            <div class="card-image-title-content">
                                <span class="card-image-title-category"><?php echo esc_html( $cat_name ); ?></span>
                                <h3 class="card-image-title-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h3>
                                <div class="card-image-title-date"><?php echo get_the_date( 'Y-m-d' ); ?></div>
                            </div>
                        </article>
                        <?php
                    }
                    wp_reset_postdata();
                }
                ?>
            </div>
        </div>

        <!-- ROW 2: Two Columns with 4 Cards Each -->
        <div class="row-two-columns">
            <div class="column-with-header">
                <div class="row-column-header"><?php echo esc_html( get_theme_mod( 'replica_row2_col1_title', 'Latest News' ) ); ?></div>
                <div class="cards-column">
                <?php
                $r2c1_type = get_theme_mod( 'replica_row2_col1_type', 'latest' );
                $r2c1_cat  = get_theme_mod( 'replica_row2_col1_category', 0 );
                $r2c1_ids  = get_theme_mod( 'replica_row2_col1_ids', '' );
                $r2c1_cnt  = get_theme_mod( 'replica_row2_col1_count', 4 );
                $row2_left = new WP_Query( replica_tajtimes_build_query( $r2c1_type, $r2c1_cnt, $r2c1_cat, $r2c1_ids ) );
                if ( $row2_left->have_posts() ) {
                    while ( $row2_left->have_posts() ) {
                        $row2_left->the_post();
                        $categories = get_the_category();
                        $cat_name = ! empty( $categories ) ? $categories[0]->name : 'Uncategorized';
                        ?>
                        <article class="card-medium">
                            <?php if ( has_post_thumbnail() ) { ?>
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail( 'thumbnail', array( 'class' => 'card-medium-img' ) ); ?>
                                </a>
                            <?php } ?>
                            <div class="card-medium-content">
                                <span class="card-medium-category"><?php echo esc_html( $cat_name ); ?></span>
                                <h3 class="card-medium-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h3>
                                <div class="card-medium-date"><?php echo get_the_date( 'Y-m-d' ); ?></div>
                            </div>
                        </article>
                        <?php
                    }
                    wp_reset_postdata();
                }
                ?>
                </div>
            </div>

            <div class="column-with-header">
                <div class="row-column-header"><?php echo esc_html( get_theme_mod( 'replica_row2_col2_title', 'Maharashtra' ) ); ?></div>
                <div class="cards-column">
                <?php
                $r2c2_type = get_theme_mod( 'replica_row2_col2_type', 'latest' );
                $r2c2_cat  = get_theme_mod( 'replica_row2_col2_category', 0 );
                $r2c2_ids  = get_theme_mod( 'replica_row2_col2_ids', '' );
                $r2c2_cnt  = get_theme_mod( 'replica_row2_col2_count', 4 );
                $row2_right = new WP_Query( replica_tajtimes_build_query( $r2c2_type, $r2c2_cnt, $r2c2_cat, $r2c2_ids ) );
                if ( $row2_right->have_posts() ) {
                    while ( $row2_right->have_posts() ) {
                        $row2_right->the_post();
                        $categories = get_the_category();
                        $cat_name = ! empty( $categories ) ? $categories[0]->name : 'Uncategorized';
                        ?>
                        <article class="card-medium">
                            <?php if ( has_post_thumbnail() ) { ?>
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail( 'thumbnail', array( 'class' => 'card-medium-img' ) ); ?>
                                </a>
                            <?php } ?>
                            <div class="card-medium-content">
                                <span class="card-medium-category"><?php echo esc_html( $cat_name ); ?></span>
                                <h3 class="card-medium-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h3>
                                <div class="card-medium-date"><?php echo get_the_date( 'Y-m-d' ); ?></div>
                            </div>
                        </article>
                        <?php
                    }
                    wp_reset_postdata();
                }
                ?>
                </div>
            </div>
        </div>

        <!-- ROW 3: Header with Featured Post + 4 Cards -->
        <div class="column-with-header">
            <div class="row-column-header"><?php echo esc_html( get_theme_mod( 'replica_row3_title', 'Space Technology' ) ); ?></div>
            <div class="row-three-layout">
                <!-- Featured Post Left -->
                <div class="row-three-left">
                    <?php
                    $r3_type = get_theme_mod( 'replica_row3_type', 'latest' );
                    $r3_cat  = get_theme_mod( 'replica_row3_category', 0 );
                    $r3_ids  = get_theme_mod( 'replica_row3_ids', '' );
                    $r3_from = get_theme_mod( 'replica_row3_date_from', '' );
                    $r3_to   = get_theme_mod( 'replica_row3_date_to', '' );
                    $row3_featured = new WP_Query( replica_tajtimes_build_query( $r3_type, 1, $r3_cat, $r3_ids, $r3_from, $r3_to ) );
                    if ( $row3_featured->have_posts() ) {
                        while ( $row3_featured->have_posts() ) {
                            $row3_featured->the_post();
                            $categories = get_the_category();
                            $cat_name = ! empty( $categories ) ? $categories[0]->name : 'Uncategorized';
                            ?>
                            <article class="featured-post-large">
                                <?php if ( has_post_thumbnail() ) { ?>
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_post_thumbnail( 'medium_large', array( 'class' => 'featured-post-large-image' ) ); ?>
                                    </a>
                                <?php } else { ?>
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/default-post.svg" alt="<?php the_title(); ?>" class="featured-post-large-image" />
                                <?php } ?>
                                <div class="featured-post-large-content">
                                    <div>
                                        <span class="featured-post-large-category"><?php echo esc_html( $cat_name ); ?></span>
                                        <h2 class="featured-post-large-title">
                                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                        </h2>
                                    </div>
                                    <div class="featured-post-large-date"><?php echo get_the_date( 'Y-m-d' ); ?></div>
                                </div>
                            </article>
                            <?php
                        }
                        wp_reset_postdata();
                    } else {
                        // Default featured post
                        ?>
                        <article class="featured-post-large">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/default-post.svg" alt="Default Post" class="featured-post-large-image" />
                            <div class="featured-post-large-content">
                                <div>
                                    <span class="featured-post-large-category">Space Technology</span>
                                    <h2 class="featured-post-large-title">
                                        <a href="#">NASA's New Mars Mission to Launch in 2026, Will Search for Signs of Life</a>
                                    </h2>
                                </div>
                                <div class="featured-post-large-date"><?php echo date('Y-m-d'); ?></div>
                            </div>
                        </article>
                        <?php
                    }
                    ?>
                </div>

                <!-- 4 Cards Right -->
                <div class="row-three-right">
                    <?php
                    $r3_cnt = get_theme_mod( 'replica_row3_count', 5 );
                    $row3_cards = new WP_Query( replica_tajtimes_build_query( $r3_type, max( 0, $r3_cnt - 1 ), $r3_cat, $r3_ids, $r3_from, $r3_to ) );
                    
                    $card_count = 0;
                    if ( $row3_cards->have_posts() ) {
                        while ( $row3_cards->have_posts() ) {
                            $row3_cards->the_post();
                            $card_count++;
                            $categories = get_the_category();
                            $cat_name = ! empty( $categories ) ? $categories[0]->name : 'Uncategorized';
                            ?>
                            <article class="card-row3">
                                <?php if ( has_post_thumbnail() ) { ?>
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_post_thumbnail( 'thumbnail', array( 'class' => 'card-row3-img' ) ); ?>
                                    </a>
                                <?php } else { ?>
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/default-post.svg" alt="<?php the_title(); ?>" class="card-row3-img" />
                                <?php } ?>
                                <div class="card-row3-content">
                                    <span class="card-row3-category"><?php echo esc_html( $cat_name ); ?></span>
                                    <h3 class="card-row3-title">
                                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                    </h3>
                                    <div class="card-row3-date"><?php echo get_the_date( 'Y-m-d' ); ?></div>
                                </div>
                            </article>
                            <?php
                        }
                        wp_reset_postdata();
                    }
                    
                    // Add default cards if less than 4
                    $default_titles = array(
                        'ISRO Chandrayaan-4 Mission to Launch Next Year',
                        'SpaceX Successfully Tests Starship Rocket',
                        'James Webb Telescope Discovers New Galaxies',
                        'India Gaganyaan Mission in Final Preparation Stage'
                    );
                    
                    for ( $i = $card_count; $i < 4; $i++ ) {
                        ?>
                        <article class="card-row3">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/default-post.svg" alt="Default" class="card-row3-img" />
                            <div class="card-row3-content">
                                <span class="card-row3-category">Space Technology</span>
                                <h3 class="card-row3-title">
                                    <a href="#"><?php echo $default_titles[$i]; ?></a>
                                </h3>
                                <div class="card-row3-date"><?php echo date('Y-m-d'); ?></div>
                            </div>
                        </article>
                        <?php
                    }
                    ?>
                </div>
            </div>
        </div>

        <!-- ROW 4: Horizontal Cards -->
        <div class="column-with-header">
            <div class="row-column-header"><?php echo esc_html( get_theme_mod( 'replica_row4_title', 'Travel' ) ); ?></div>
            <div class="row-horizontal">
                <?php
                $r4_type = get_theme_mod( 'replica_row4_type', 'latest' );
                $r4_cat  = get_theme_mod( 'replica_row4_category', 0 );
                $r4_ids  = get_theme_mod( 'replica_row4_ids', '' );
                $r4_from = get_theme_mod( 'replica_row4_date_from', '' );
                $r4_to   = get_theme_mod( 'replica_row4_date_to', '' );
                $r4_cnt  = get_theme_mod( 'replica_row4_count', 6 );
                $row4_cards = new WP_Query( replica_tajtimes_build_query( $r4_type, $r4_cnt, $r4_cat, $r4_ids, $r4_from, $r4_to ) );
                
                $card_count = 0;
                if ( $row4_cards->have_posts() ) {
                    while ( $row4_cards->have_posts() ) {
                        $row4_cards->the_post();
                        $card_count++;
                        $categories = get_the_category();
                        $cat_name = ! empty( $categories ) ? $categories[0]->name : 'Uncategorized';
                        ?>
                        <article class="card-horizontal">
                            <?php if ( has_post_thumbnail() ) { ?>
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail( 'thumbnail', array( 'class' => 'card-horizontal-img' ) ); ?>
                                </a>
                            <?php } ?>
                            <div class="card-horizontal-content">
                                <span class="card-horizontal-category"><?php echo esc_html( $cat_name ); ?></span>
                                <h3 class="card-horizontal-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h3>
                            </div>
                        </article>
                        <?php
                    }
                    wp_reset_postdata();
                }
                
                // Add default cards if less than 6
                $default_titles = array(
                    'Best Time to Visit Beautiful Valleys of Ladakh',
                    'Spend Holidays on Goa Beaches, Know Travel Tips',
                    'Exciting Boat Ride Experience in Kerala Backwaters',
                    'Enjoy Snowfall in Himachal Pradesh - Shimla Manali Guide',
                    'Historical Tour of Rajasthan Forts and Palaces',
                    'Best Routes for Adventure Trekking in Uttarakhand'
                );
                
                for ( $i = $card_count; $i < 6; $i++ ) {
                    ?>
                    <article class="card-horizontal">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/default-post.svg" alt="Default" class="card-horizontal-img" />
                        <div class="card-horizontal-content">
                            <span class="card-horizontal-category">Travel</span>
                            <h3 class="card-horizontal-title">
                                <a href="#"><?php echo $default_titles[$i]; ?></a>
                            </h3>
                        </div>
                    </article>
                    <?php
                }
                ?>
            </div>
        </div>
        <div class="row-view-all">
            <a href="<?php echo esc_url( home_url( '/posts' ) ); ?>" class="view-all-link">View All →</a>
        </div>

    </div>

    <!-- Widget Area Sidebar -->
    <div class="widget-area">
        <?php
        $w_type = get_theme_mod( 'replica_widget_type', 'latest' );
        $w_cat  = get_theme_mod( 'replica_widget_category', 0 );
        $w_ids  = get_theme_mod( 'replica_widget_ids', '' );
        $w_from = get_theme_mod( 'replica_widget_date_from', '' );
        $w_to   = get_theme_mod( 'replica_widget_date_to', '' );
        $w_cnt  = get_theme_mod( 'replica_widget_count', 7 );
        $thumb_pos = get_theme_mod( 'replica_widget_thumb_position', 'right' );
        $all_posts = new WP_Query( replica_tajtimes_build_query( $w_type, $w_cnt, $w_cat, $w_ids, $w_from, $w_to ) );
        
        if ( $all_posts->have_posts() ) {
            $post_count = 0;
            while ( $all_posts->have_posts() ) {
                $all_posts->the_post();
                $post_count++;
                $categories = get_the_category();
                $cat_name = ! empty( $categories ) ? $categories[0]->name : 'Uncategorized';

                if ( 1 === $post_count ) {
                    // Featured post
                    ?>
                    <article class="widget-featured-post">
                        <?php if ( has_post_thumbnail() ) { ?>
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail( 'medium', array( 'class' => 'widget-featured-img' ) ); ?>
                            </a>
                        <?php } ?>
                        <div class="widget-featured-content">
                            <div>
                                <span class="widget-featured-category"><?php echo esc_html( $cat_name ); ?></span>
                                <h3 class="widget-featured-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h3>
                            </div>
                            <div class="widget-featured-date"><?php echo get_the_date( 'Y-m-d' ); ?></div>
                        </div>
                    </article>
                    <?php
                } else {
                    // Regular cards
                    ?>
                    <article class="widget-card widget-thumb-<?php echo esc_attr( $thumb_pos ); ?>">
                        <div class="widget-card-content">
                            <span class="widget-card-category"><?php echo esc_html( $cat_name ); ?></span>
                            <h4 class="widget-card-title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h4>
                            <div class="widget-card-date"><?php echo get_the_date( 'Y-m-d' ); ?></div>
                        </div>
                        <?php if ( has_post_thumbnail() ) { ?>
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail( 'thumbnail', array( 'class' => 'widget-card-img' ) ); ?>
                            </a>
                        <?php } ?>
                    </article>
                    <?php
                }
            }
            wp_reset_postdata();
        }
        ?>
    </div>
</div>

<?php
get_footer();
?>
