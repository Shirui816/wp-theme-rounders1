<?php
/**
 * The template for displaying Comments.
 */
if ( post_password_required() ) {
    return;
}

$commenter = wp_get_current_commenter();
$req       = get_option( 'require_name_email' );
$aria_req  = $req ? ' aria-required="true" required' : '';
?>

<div id="comments" class="comments">
    <?php if ( have_comments() ) : ?>
        <h4>
            <?php
            printf(
                _nx( '1 Comment:', '%1$s Comments:', get_comments_number(), 'comments title', 'rounders1' ),
                number_format_i18n( get_comments_number() )
            );
            ?>
        </h4>

        <ol class="comments-block">
            <?php
            wp_list_comments(
                array(
                    'style'       => 'ol',
                    'short_ping'  => true,
                    'avatar_size' => 37,
                )
            );
            ?>
        </ol>

        <?php if ( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ) : ?>
            <nav class="navigation comment-navigation" role="navigation">
                <h1 class="screen-reader-text section-heading"><?php esc_html_e( 'Comment navigation', 'rounders1' ); ?></h1>
                <div class="nav-previous"><?php previous_comments_link( __( '&larr; Older Comments', 'rounders1' ) ); ?></div>
                <div class="nav-next"><?php next_comments_link( __( 'Newer Comments &rarr;', 'rounders1' ) ); ?></div>
            </nav>
        <?php endif; ?>

        <?php if ( ! comments_open() && get_comments_number() ) : ?>
            <p class="no-comments"><?php esc_html_e( 'Comments are closed.', 'rounders1' ); ?></p>
        <?php endif; ?>

        <hr class="comments-divider">
    <?php else : ?>
        <h4>No Comments.</h4>
    <?php endif; ?>

    <div class="comment-footer">
        <p class="mathjax_ignore comment-syntax-hint">
            You can use &lt;pre&gt;&lt;code class="language-xxx"&gt;...&lt;/code&gt;&lt;/pre&gt; to post codes and &#36;...&#36;, &#36;&#36;...&#36;&#36; to post LaTeX inline/standalone equations.
        </p>

        <?php
        $comment_form_args = array(
            'fields' => apply_filters(
                'comment_form_default_fields',
                array(
                    'author' => '<div class="comment-form-row comment-form-author">'
                        . '<label class="comment-field-label" for="author">' . esc_html__( 'Name' ) . ( $req ? ' <span class="required">*</span>' : '' ) . '</label>'
                        . '<input class="comment-input" id="author" name="author" type="text" value="' . esc_attr( $commenter['comment_author'] ) . '"' . $aria_req . ' />'
                        . '</div>',
                    'email'  => '<div class="comment-form-row comment-form-email">'
                        . '<label class="comment-field-label" for="email">' . esc_html__( 'Email' ) . ( $req ? ' <span class="required">*</span>' : '' ) . '</label>'
                        . '<input class="comment-input" id="email" name="email" type="email" value="' . esc_attr( $commenter['comment_author_email'] ) . '"' . $aria_req . ' />'
                        . '</div>',
                    'url'    => '<div class="comment-form-row comment-form-url">'
                        . '<label class="comment-field-label" for="url">' . esc_html__( 'Website', 'rounders1' ) . '</label>'
                        . '<input class="comment-input" id="url" name="url" type="url" value="' . esc_attr( $commenter['comment_author_url'] ) . '" />'
                        . '</div>',
                )
            ),
            'comment_field' => '<p class="comment-form-comment">'
                . '<label for="comment" class="comment-textarea-label">' . esc_html__( 'Comments *' ) . '</label>'
                . '<textarea class="comment-textarea" id="comment" name="comment" cols="40" rows="7" aria-required="true" required></textarea>'
                . '</p>',
            'comment_notes_after' => '',
            'class_submit'        => 'comment-submit',
        );

        comment_form( $comment_form_args );
        ?>
    </div>
</div><!-- #comments -->
