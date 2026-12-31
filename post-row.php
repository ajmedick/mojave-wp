<article id="post-<?php the_ID(); ?>" <?php post_class( 'mojave-post-row' ); ?>>
    <a class="row" href="<?php the_permalink(); ?>">
        <span class="small"><?php echo esc_html( get_the_date() ); ?></span>
        <span class="row-title"><?php echo esc_html( get_the_title() ?: __( '(Untitled)', 'mojave-wp' ) ); ?></span>
        <b aria-hidden="true">↗</b>
    </a>
    <?php if ( ! is_front_page() || is_paged() ) : ?>
        <div class="entry-excerpt"><?php the_excerpt(); ?></div>
    <?php endif; ?>
</article>
