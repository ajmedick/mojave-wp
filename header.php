<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'mojave-wp' ); ?></a>
<div class="mojave-shell">
    <header class="mojave-header">
        <a class="mojave-mark" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Home', 'mojave-wp' ); ?>">✳</a>
        <div><?php echo esc_html( get_theme_mod( 'mojave_location', '' ) ); ?> &nbsp;
        <time data-zone="<?php echo esc_attr( wp_timezone_string() ); ?>" data-offset="<?php echo esc_attr( wp_timezone()->getOffset( new DateTimeImmutable() ) ); ?>"></time></div>
    </header>
