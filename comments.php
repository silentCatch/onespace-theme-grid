<?php
/**
 * Comments Template
 */

if ( post_password_required() ) {
    return;
}
?>

<div id="comments" class="comments-area" style="margin-top: 50px; padding-top: 30px; border-top: 2px solid var(--border);">

    <?php if ( have_comments() ) : ?>
        <h3 class="comments-title" style="margin-bottom: 25px; font-size: 22px;">
            <?php
            $comment_count = get_comments_number();
            if ( 1 === $comment_count ) {
                esc_html_e( '1 Comment', 'replica-tajtimes' );
            } else {
                echo esc_html( sprintf( _n( '%s Comment', '%s Comments', $comment_count, 'replica-tajtimes' ), $comment_count ) );
            }
            ?>
        </h3>

        <ol class="comment-list" style="list-style: none; padding: 0;">
            <?php
            wp_list_comments( array(
                'type'      => 'comment',
                'callback'  => 'replica_tajtimes_comment_callback',
                'short_ping' => true,
            ) );
            ?>
        </ol>

        <?php if ( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ) : ?>
            <nav id="comment-nav-above" class="comment-navigation" style="margin-bottom: 30px;">
                <h1 class="screen-reader-text"><?php esc_html_e( 'Comment navigation', 'replica-tajtimes' ); ?></h1>
                <div class="nav-previous"><?php previous_comments_link( esc_html__( '← Older Comments', 'replica-tajtimes' ) ); ?></div>
                <div class="nav-next"><?php next_comments_link( esc_html__( 'Newer Comments →', 'replica-tajtimes' ) ); ?></div>
            </nav>
        <?php endif; ?>

    <?php endif; ?>

    <?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
        <p class="no-comments" style="margin: 20px 0; padding: 15px; background-color: var(--bg-secondary); border-radius: 5px;">
            <?php esc_html_e( 'Comments are closed.', 'replica-tajtimes' ); ?>
        </p>
    <?php endif; ?>

    <?php
    $args = array(
        'title_reply'          => __( 'Leave a Comment', 'replica-tajtimes' ),
        'label_submit'         => __( 'Post Comment', 'replica-tajtimes' ),
        'comment_field'        => '<p class="comment-form-comment"><label for="comment">' . esc_html__( 'Comment', 'replica-tajtimes' ) . ' <span class="required">*</span></label><textarea id="comment" name="comment" cols="45" rows="8" required></textarea></p>',
        'fields'               => array(
            'author' => '<p class="comment-form-author"><label for="author">' . esc_html__( 'Name', 'replica-tajtimes' ) . ' <span class="required">*</span></label><input id="author" name="author" type="text" required /></p>',
            'email'  => '<p class="comment-form-email"><label for="email">' . esc_html__( 'Email', 'replica-tajtimes' ) . ' <span class="required">*</span></label><input id="email" name="email" type="email" required /></p>',
            'url'    => '<p class="comment-form-url"><label for="url">' . esc_html__( 'Website', 'replica-tajtimes' ) . '</label><input id="url" name="url" type="url" /></p>',
        ),
    );

    comment_form( $args );
    ?>

</div><!-- #comments -->

<?php

/**
 * Custom comment callback
 */
function replica_tajtimes_comment_callback( $comment, $args, $depth ) {
    ?>
    <li id="comment-<?php comment_ID(); ?>" class="<?php comment_class( '', $comment ); ?>" style="margin-bottom: 30px; padding: 20px; background-color: var(--bg-secondary); border-radius: 5px;">
        <div class="comment-author vcard" style="margin-bottom: 10px;">
            <?php
            if ( 0 !== $args['avatar_size'] ) {
                echo get_avatar( $comment, $args['avatar_size'], '', '', array( 'style' => 'margin-right: 10px; border-radius: 50%;' ) );
            }
            ?>
            <b class="fn"><?php comment_author_link( $comment ); ?></b>
            <span class="says" style="color: var(--text-secondary); font-size: 14px; margin-left: 10px;">
                <?php _e( 'says:', 'replica-tajtimes' ); ?>
            </span>
        </div>

        <div class="comment-meta commentmetadata" style="color: var(--text-secondary); font-size: 14px; margin-bottom: 10px;">
            <a href="<?php echo esc_url( get_comment_link( $comment, $args ) ); ?>">
                <?php
                /* translators: 1: date, 2: time */
                printf( esc_html__( '%1$s at %2$s', 'replica-tajtimes' ), get_comment_date( 'F j, Y', $comment ), get_comment_time() );
                ?>
            </a>
            <?php
            edit_comment_link( esc_html__( 'Edit', 'replica-tajtimes' ), '  ', '' );
            ?>
        </div>

        <div class="comment-content" style="margin-bottom: 10px;">
            <?php comment_text(); ?>
        </div>

        <div class="reply" style="margin-top: 10px;">
            <?php
            comment_reply_link(
                array_merge(
                    $args,
                    array(
                        'depth'      => $depth,
                        'max_depth'  => $args['max_depth'],
                        'reply_text' => esc_html__( 'Reply', 'replica-tajtimes' ),
                    )
                )
            );
            ?>
        </div>
    </li>
    <?php
}
?>
