<?php
/**
 * Header Template
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <?php $sticky = get_theme_mod( 'replica_header_sticky', false ); ?>
    <header class="header<?php echo $sticky ? ' header-sticky' : ''; ?>">
        <div class="header-container">
            <div class="logo">
                <?php
                if ( has_custom_logo() ) {
                    $w = absint( get_theme_mod( 'replica_logo_width', 120 ) );
                    $h = absint( get_theme_mod( 'replica_logo_height', 40 ) );
                    // Render custom logo with inline size constraints for preview
                    $logo = get_theme_mod( 'custom_logo' );
                    if ( $logo ) {
                        $src = wp_get_attachment_image_url( $logo, 'full' );
                        echo '<a href="' . esc_url( home_url( '/' ) ) . '" class="custom-logo-link"><img src="' . esc_url( $src ) . '" style="max-width:' . $w . 'px; max-height:' . $h . 'px; height:auto; width:auto;" alt="' . esc_attr( get_bloginfo('name') ) . '" /></a>';
                    } else {
                        the_custom_logo();
                    }
                } else {
                    echo '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html( get_bloginfo( 'name' ) ) . '</a>';
                }
                ?>
            </div>

            <nav class="navigation">
                <?php
                wp_nav_menu( array(
                    'theme_location' => 'primary',
                    'fallback_cb'    => 'wp_page_menu',
                    'container'      => false,
                    'items_wrap'     => '<ul class="nav-menu">%3$s</ul>',
                    'depth'          => 2,
                ) );
                ?>
            </nav>

            <div class="header-controls">
                <div class="search-container">
                    <?php if ( get_theme_mod( 'replica_show_search', true ) ) : ?>
                    <div class="search-input-wrapper" id="searchInputWrapper">
                        <input type="text" class="search-input" id="searchInputAnimated" placeholder="Search..." autocomplete="off">
                    </div>
                    <button class="search-toggle" id="searchToggle" aria-label="Search">
                        <span>🔍</span>
                    </button>
                    <?php endif; ?>
                </div>
                <?php if ( get_theme_mod( 'replica_show_theme_toggle', true ) ) : ?>
                <button class="theme-toggle" id="themeToggle" aria-label="Toggle dark mode">
                    <span id="themeIcon">🌙</span>
                </button>
                <?php endif; ?>
                
                <!-- Hamburger Menu Button -->
                <button class="hamburger-menu" id="hamburgerMenu" aria-label="Toggle menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </header>

    <!-- Mobile Navigation Menu -->
    <nav class="mobile-nav" id="mobileNav">
        <?php
        wp_nav_menu( array(
            'theme_location' => 'primary',
            'fallback_cb'    => 'wp_page_menu',
            'container'      => false,
            'items_wrap'     => '<ul>%3$s</ul>',
            'depth'          => 2,
        ) );
        ?>
    </nav>

    <!-- Search Bar -->
    <?php if ( get_theme_mod( 'replica_show_search', true ) ) : ?>
    <div class="search-bar" id="searchBar">
        <div class="search-bar-container">
            <input type="text" class="search-input" id="searchInput" placeholder="Search..." autocomplete="off">
            <button class="search-close" id="searchClose" aria-label="Close search">✕</button>
        </div>
        <div class="search-results" id="searchResults"></div>
    </div>
    <?php endif; ?>

    <!-- Breaking News Marquee -->
    <div class="breaking-news-bar">
        <div class="breaking-news-label">Breaking News</div>
        <div class="breaking-news-content">
            <div class="breaking-news-scroll">
                <?php
                $breaking_posts = new WP_Query( array(
                    'posts_per_page' => 10,
                    'orderby'        => 'date',
                    'order'          => 'DESC',
                    'post_status'    => 'publish',
                ) );

                if ( $breaking_posts->have_posts() ) {
                    while ( $breaking_posts->have_posts() ) {
                        $breaking_posts->the_post();
                        echo '<span class="breaking-news-item"><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a></span>';
                    }
                    wp_reset_postdata();
                }
                ?>
            </div>
        </div>
    </div>

    <div class="container">
