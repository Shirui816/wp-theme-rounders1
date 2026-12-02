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
                        <?php edit_post_link( 'Edit', '', '' ); ?>
                    </span>
                </div>
                <?php if ( has_category() ) : ?>
                    <div class="post-footer-line post-footer-line-2">
                        Labels: <?php the_category( ', ' ); ?>
                    </div>
                <?php endif; ?>
            </div>
        </article>

        <?php
        if ( comments_open() || get_comments_number() ) :
            comments_template();
        endif;
        ?>

        <div class="blog-pager single-pager" id="blog-pager">
            <?php
            the_post_navigation(
                array(
                    'next_text' => __( 'Newer' ),
                    'prev_text' => __( 'Older' ),
                )
            );
            ?>
        </div>
    <?php endwhile; ?>
<?php else : ?>
    <div class="post post-empty">
        <div class="notice-box">There are no posts!</div>
    </div>
<?php endif; ?>

<?php get_footer(); ?>
