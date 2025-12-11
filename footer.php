<?php
/**
 * Footer Template
 */
?>
    </div><!-- .container -->

    <footer class="footer">
        <div class="footer-top">
            <div class="footer-container">
                <div class="footer-column">
                    <?php if ( is_active_sidebar( 'footer-1' ) ) {
                        dynamic_sidebar( 'footer-1' );
                    } else { ?>
                        <h3 class="footer-widget-title">Description</h3>
                        <p><?php bloginfo( 'description' ); ?></p>
                        <p>Your trusted source for news and updates. Stay informed with our comprehensive coverage.</p>
                    <?php } ?>
                </div>

                <div class="footer-column">
                    <?php if ( is_active_sidebar( 'footer-2' ) ) {
                        dynamic_sidebar( 'footer-2' );
                    } else { ?>
                        <h3 class="footer-widget-title">Categories</h3>
                        <ul class="footer-list">
                            <?php
                            $categories = get_categories( array(
                                'number' => 5,
                                'orderby' => 'count',
                                'order' => 'DESC',
                            ) );
                            if ( $categories ) {
                                foreach ( $categories as $cat ) {
                                    echo '<li><a href="' . esc_url( get_category_link( $cat->term_id ) ) . '">' . esc_html( $cat->name ) . '</a></li>';
                                }
                            } else {
                                echo '<li><a href="#">Technology</a></li>';
                                echo '<li><a href="#">Business</a></li>';
                                echo '<li><a href="#">Sports</a></li>';
                                echo '<li><a href="#">Entertainment</a></li>';
                            }
                            ?>
                        </ul>
                    <?php } ?>
                </div>

                <div class="footer-column">
                    <?php if ( is_active_sidebar( 'footer-3' ) ) {
                        dynamic_sidebar( 'footer-3' );
                    } else { ?>
                        <h3 class="footer-widget-title">Quick Links</h3>
                        <ul class="footer-list">
                            <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
                            <li><a href="<?php echo esc_url( home_url( '/about' ) ); ?>">About Us</a></li>
                            <li><a href="<?php echo esc_url( home_url( '/contact' ) ); ?>">Contact</a></li>
                            <li><a href="<?php echo esc_url( home_url( '/privacy-policy' ) ); ?>">Privacy Policy</a></li>
                            <li><a href="<?php echo esc_url( home_url( '/terms' ) ); ?>">Terms of Service</a></li>
                        </ul>
                    <?php } ?>
                </div>

                <div class="footer-column">
                    <?php if ( is_active_sidebar( 'footer-4' ) ) {
                        dynamic_sidebar( 'footer-4' );
                    } else { ?>
                        <h3 class="footer-widget-title">Follow Us</h3>
                        <div class="social-links">
                            <?php
                            $nets = array( 'facebook','twitter','instagram','youtube','linkedin' );
                            foreach ( $nets as $net ) {
                                $url = get_theme_mod( 'replica_footer_' . $net, '' );
                                if ( $url ) {
                                    echo '<a href="' . esc_url( $url ) . '" class="social-link" target="_blank" rel="noopener" aria-label="' . esc_attr( ucfirst( $net ) ) . '">' . esc_html( ucfirst( $net ) ) . '</a>';
                                }
                            }
                            ?>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>

        <?php if ( get_theme_mod( 'replica_footer_bottom_show', true ) ) : ?>
        <?php $pos = get_theme_mod( 'replica_footer_bottom_position', 'center' ); ?>
        <div class="footer-bottom footer-bottom-pos-<?php echo esc_attr( $pos ); ?>">
            <div class="footer-bottom-container">
                <p><?php echo esc_html( get_theme_mod( 'replica_footer_bottom_text', '© ' . date('Y') . ' All rights reserved.' ) ); ?></p>
            </div>
        </div>
        <?php endif; ?>
    </footer>

    <?php wp_footer(); ?>
</body>
</html>
