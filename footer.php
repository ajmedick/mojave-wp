    <?php $signup = get_theme_mod( 'mojave_newsletter', '' ); ?>
    <?php if ( $signup && ! is_404() ) : ?>
        <aside><a href="<?php echo esc_url( $signup ); ?>"><?php esc_html_e( 'Subscribe to the newsletter ↗', 'mojave-wp' ); ?></a></aside>
    <?php endif; ?>
    <footer class="mojave-footer">
        <?php if ( has_nav_menu( 'footer' ) ) : ?>
            <nav aria-label="<?php esc_attr_e( 'Footer links', 'mojave-wp' ); ?>">
                <?php wp_nav_menu( array( 'theme_location' => 'footer', 'fallback_cb' => false, 'container' => false, 'depth' => 1 ) ); ?>
            </nav>
        <?php endif; ?>
        <button type="button" id="tone" aria-label="<?php esc_attr_e( 'Cycle desert colors', 'mojave-wp' ); ?>"><?php esc_html_e( 'Olive', 'mojave-wp' ); ?></button>
    </footer>
</div>
<?php wp_footer(); ?>
</body>
</html>
