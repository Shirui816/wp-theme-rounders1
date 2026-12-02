<?php
/**
 * Rounders Theme Functions
 */

function rounders_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'automatic-feed-links' );
}
add_action( 'after_setup_theme', 'rounders_theme_setup' );

function rounders_enqueue_assets() {
    wp_enqueue_style( 'rounders-style', get_stylesheet_uri(), array(), '2.0.0' );
    wp_enqueue_style( 'prism-style', get_template_directory_uri() . '/assets/css/prism.css', array(), null );
    wp_enqueue_script( 'prism-script', get_template_directory_uri() . '/assets/js/prism.js', array(), null, true );
}
add_action( 'wp_enqueue_scripts', 'rounders_enqueue_assets' );

function rounders_register_sidebars() {
    register_sidebar(
        array(
            'id'            => 'sidebartop',
            'name'          => __( 'Primary Sidebar' ),
            'description'   => __( 'Top colored sidebar area.' ),
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h3 class="sidebar-title">',
            'after_title'   => '</h3>',
        )
    );

    register_sidebar(
        array(
            'id'            => 'sidebarbottom',
            'name'          => __( 'Secondary Sidebar' ),
            'description'   => __( 'Main white sidebar area.' ),
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h3 class="sidebar-title">',
            'after_title'   => '</h3>',
        )
    );
}
add_action( 'widgets_init', 'rounders_register_sidebars' );

function rounders_comment_form_cookies( $fields ) {
    $commenter = wp_get_current_commenter();
    $consent   = empty( $commenter['comment_author_email'] ) ? '' : ' checked="checked"';

    $fields['cookies'] = '<p class="comment-form-cookies-consent">'
        . '<label for="wp-comment-cookies-consent">'
        . '<input id="wp-comment-cookies-consent" name="wp-comment-cookies-consent" type="checkbox" value="yes"' . $consent . ' /> '
        . esc_html__( 'Remember me in this browser.', 'rounders1' )
        . '</label></p>';

    return $fields;
}
add_filter( 'comment_form_default_fields', 'rounders_comment_form_cookies' );

/**
 * Rounders Collapsible Archive Widget (Zero JS, Native <details>/<summary>)
 */
class Rounders_Archive_Widget extends WP_Widget {

    public function __construct() {
        parent::__construct(
            'rounders_archive_widget',
            __( 'Rounders Archive', 'rounders1' ),
            array( 'description' => __( 'Collapsible Year -> Month (-> Posts) archive tree.', 'rounders1' ) )
        );
    }

    public function widget( $args, $instance ) {
        $title      = ! empty( $instance['title'] ) ? $instance['title'] : __( 'Archive', 'rounders1' );
        $show_count = ! isset( $instance['show_count'] ) || ! empty( $instance['show_count'] );
        $show_posts = ! isset( $instance['show_posts'] ) || ! empty( $instance['show_posts'] );

        echo $args['before_widget'];
        if ( ! empty( $title ) ) {
            echo $args['before_title'] . esc_html( apply_filters( 'widget_title', $title ) ) . $args['after_title'];
        }

        $cache_key = 'rounders_archive_html_' . ( $show_count ? '1' : '0' ) . '_' . ( $show_posts ? '1' : '0' );
        $html      = get_transient( $cache_key );

        if ( false === $html ) {
            $posts = get_posts(
                array(
                    'post_type'              => 'post',
                    'post_status'            => 'publish',
                    'numberposts'            => -1,
                    'orderby'                => 'date',
                    'order'                  => 'DESC',
                    'no_found_rows'          => true,
                    'update_post_meta_cache' => false,
                )
            );

            $tree = array();
            foreach ( $posts as $post ) {
                $year  = (int) mysql2date( 'Y', $post->post_date );
                $month = (int) mysql2date( 'n', $post->post_date );
                $tree[ $year ][ $month ][] = array(
                    'title' => get_the_title( $post ),
                    'url'   => get_permalink( $post ),
                );
            }

            ob_start();
            if ( ! empty( $tree ) ) {
                echo '<div class="rounders-archive">';
                $is_first_year = true;

                foreach ( $tree as $year => $months ) {
                    $year_count = 0;
                    foreach ( $months as $month_posts ) {
                        $year_count += count( $month_posts );
                    }

                    $year_open = $is_first_year ? ' open' : '';
                    echo '<details class="archive-year"' . $year_open . '>';
                    echo '<summary>';
                    echo '<a href="' . esc_url( get_year_link( $year ) ) . '">' . esc_html( $year ) . '</a>';
                    if ( $show_count ) {
                        echo ' <span class="archive-count">(' . (int) $year_count . ')</span>';
                    }
                    echo '</summary>';

                    echo '<ul class="archive-months">';
                    $is_first_month = $is_first_year;

                    foreach ( $months as $month => $month_posts ) {
                        // 月份格式：默认 01~12；如需英文缩写可改为 date_i18n('M', mktime(0,0,0,$month,10))，或加“月”字
                        $month_label = sprintf( '%02d', $month );
                        $month_link  = get_month_link( $year, $month );
                        $month_count = count( $month_posts );

                        echo '<li class="archive-month-item">';
                        if ( $show_posts ) {
                            $month_open = $is_first_month ? ' open' : '';
                            echo '<details class="archive-month"' . $month_open . '>';
                            echo '<summary>';
                            echo '<a href="' . esc_url( $month_link ) . '">' . esc_html( $month_label ) . '</a>';
                            if ( $show_count ) {
                                echo ' <span class="archive-count">(' . (int) $month_count . ')</span>';
                            }
                            echo '</summary>';
                            echo '<ul class="archive-posts">';
                            foreach ( $month_posts as $item ) {
                                echo '<li><a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['title'] ) . '</a></li>';
                            }
                            echo '</ul>';
                            echo '</details>';
                        } else {
                            echo '<a href="' . esc_url( $month_link ) . '">' . esc_html( $month_label ) . '</a>';
                            if ( $show_count ) {
                                echo ' <span class="archive-count">(' . (int) $month_count . ')</span>';
                            }
                        }
                        echo '</li>';

                        $is_first_month = false;
                    }

                    echo '</ul>';
                    echo '</details>';
                    $is_first_year = false;
                }
                echo '</div>';
            }

            $html = ob_get_clean();
            set_transient( $cache_key, $html, DAY_IN_SECONDS );
        }

        echo $html;
        echo $args['after_widget'];
    }

    public function form( $instance ) {
        $title      = isset( $instance['title'] ) ? $instance['title'] : __( 'Archive', 'rounders1' );
        $show_count = ! isset( $instance['show_count'] ) || ! empty( $instance['show_count'] );
        $show_posts = ! isset( $instance['show_posts'] ) || ! empty( $instance['show_posts'] );
        ?>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title:' ); ?></label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>" />
        </p>
        <p>
            <input class="checkbox" type="checkbox" <?php checked( $show_count ); ?> id="<?php echo esc_attr( $this->get_field_id( 'show_count' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'show_count' ) ); ?>" />
            <label for="<?php echo esc_attr( $this->get_field_id( 'show_count' ) ); ?>"><?php esc_html_e( 'Show post counts', 'rounders1' ); ?></label>
        </p>
        <p>
            <input class="checkbox" type="checkbox" <?php checked( $show_posts ); ?> id="<?php echo esc_attr( $this->get_field_id( 'show_posts' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'show_posts' ) ); ?>" />
            <label for="<?php echo esc_attr( $this->get_field_id( 'show_posts' ) ); ?>"><?php esc_html_e( 'Expandable to post titles', 'rounders1' ); ?></label>
        </p>
        <?php
    }

    public function update( $new_instance, $old_instance ) {
        return array(
            'title'      => sanitize_text_field( $new_instance['title'] ?? '' ),
            'show_count' => ! empty( $new_instance['show_count'] ) ? 1 : 0,
            'show_posts' => ! empty( $new_instance['show_posts'] ) ? 1 : 0,
        );
    }
}

function rounders_register_archive_widget() {
    register_widget( 'Rounders_Archive_Widget' );
}
add_action( 'widgets_init', 'rounders_register_archive_widget' );

function rounders_flush_archive_cache() {
    foreach ( array( '1_1', '1_0', '0_1', '0_0' ) as $suffix ) {
        delete_transient( 'rounders_archive_html_' . $suffix );
    }
}
add_action( 'save_post', 'rounders_flush_archive_cache' );
add_action( 'deleted_post', 'rounders_flush_archive_cache' );
add_action( 'trash_post', 'rounders_flush_archive_cache' );
add_action( 'untrash_post', 'rounders_flush_archive_cache' );
