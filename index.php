<?php get_header(); ?>

<?php if ( have_posts() ) : ?>
    <?php while ( have_posts() ) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class( 'post uncustomized-post-template' ); ?>>
            <h3 class="post-header-h3"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
            <div class="post-body">
                <?php the_content(); ?>
                <div class="clear"></div>
            </div>
            <div class="post-footer">
                <div class="post-footer-line post-footer-line-1">
                    <span class="post-meta-left">
                        <span class="post-author">By <?php the_author(); ?></span>
                        <span class="post-timestamp">at <?php echo esc_html( get_the_time() ); ?>, <?php echo esc_html( get_the_date() ); ?></span>
                    </span>
                    <span class="post-comment-link">
                        <?php comments_popup_link( 'No comments', '1 comment', '% comments', 'comment-link' ); ?>
                        <?php edit_post_link( 'Edit', ' ', '' ); ?>
                    </span>
                </div>
                <?php if ( has_category() ) : ?>
                    <div class="post-footer-line post-footer-line-2">
                        Labels: <?php the_category( ', ' ); ?>
                    </div>
                <?php endif; ?>
            </div>
        </article>
    <?php endwhile; ?>

    <nav class="blog-pager" id="blog-pager" aria-label="Posts navigation">
        <span id="blog-pager-newer-link"><?php previous_posts_link( 'Newer Posts' ); ?></span>
        <a class="home-link" href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
        <span id="blog-pager-older-link"><?php next_posts_link( 'Older Posts' ); ?></span>
    </nav>

    <div class="blog-feeds">
        <div class="feed-links">
            Subscribe to: <a class="feed-link" href="<?php echo esc_url( get_bloginfo( 'atom_url' ) ); ?>" target="_blank" rel="noopener" type="application/atom+xml">Posts (Atom)</a>
        </div>
    </div>

<?php else : ?>
    <div class="post post-empty">
        <div class="notice-box">Sorry, the page you were looking for in this blog does not exist.</div>
    </div>
    <nav class="blog-pager" id="blog-pager">
        <span></span>
        <a class="home-link" href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
        <span></span>
    </nav>
    <div class="blog-feeds">
        <div class="feed-links">
            Subscribe to: <a class="feed-link" href="<?php echo esc_url( get_bloginfo( 'atom_url' ) ); ?>" target="_blank" rel="noopener" type="application/atom+xml">Posts (Atom)</a>
        </div>
    </div>
<?php endif; ?>

<?php get_footer(); ?>
