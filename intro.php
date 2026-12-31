<div id="intro">
    <button type="button" id="scene" aria-label="<?php esc_attr_e( 'Take the motorcycle for a ride', 'mojave-wp' ); ?>">
        <canvas aria-label="<?php esc_attr_e( 'A desert sunset, a distant tower and a motorcycle parked beside the road', 'mojave-wp' ); ?>" width="1440" height="420"><?php esc_html_e( 'Desert sunset with a motorcycle', 'mojave-wp' ); ?></canvas>
        <span><?php esc_html_e( 'ride →', 'mojave-wp' ); ?></span>
    </button>
    <div class="identity">
        <h1><?php echo esc_html( get_bloginfo( 'name' ) ); ?><i class="mojave-cursor" aria-hidden="true"></i></h1>
        <?php if ( get_theme_mod( 'mojave_photo', 0 ) && wp_attachment_is_image( get_theme_mod( 'mojave_photo', 0 ) ) ) : ?>
            <button type="button" id="portrait" aria-label="<?php esc_attr_e( 'Show portrait in color', 'mojave-wp' ); ?>" aria-pressed="false"><?php echo wp_get_attachment_image( get_theme_mod( 'mojave_photo', 0 ), 'medium' ); ?></button>
        <?php endif; ?>
    </div>
    <?php echo wp_kses_post( wpautop( esc_html( get_theme_mod( 'mojave_bio', get_bloginfo( 'description' ) ) ) ) ); ?>
</div>
