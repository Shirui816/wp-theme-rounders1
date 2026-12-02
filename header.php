<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="<?php echo esc_url( get_template_directory_uri() . '/assets/images/shi.png' ); ?>" rel="icon" type="image/png">
    <script>
        MathJax = {
            tex: {
                inlineMath: [['$', '$'], ['\\(', '\\)']]
            }
        };
    </script>
    <script async src="https://cdnjs.cloudflare.com/ajax/libs/mathjax/3.2.1/es5/tex-chtml-full.min.js" integrity="sha512-A+3TMrV8l6aD9umfABOVASom3HkxhM0xjmVDAbJd6KGxdMXWKxJ6WksBv/NY9J09G9dSSDGd6j/WsIEY1n7edA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="outer-wrapper">
    <header id="header-wrapper">
        <div id="header">
            <h1><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a></h1>
            <?php if ( get_bloginfo( 'description' ) ) : ?>
                <p class="description"><?php bloginfo( 'description' ); ?></p>
            <?php endif; ?>
        </div>
    </header>

    <div id="content-wrapper">
        <main id="main-wrapper">
