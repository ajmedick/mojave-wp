<?php get_header(); ?>
<main id="content" tabindex="-1">
    <?php if ( is_front_page() && ! is_paged() ) : ?>
        <?php get_template_part( 'intro' ); ?>
    <?php else : ?>
        <a id="back" href="<?php echo esc_url( home_url( '/' ) ); ?>">← <?php echo esc_html( get_bloginfo( 'name' ) ); ?></a>
    <?php endif; ?>

    <?php if ( is_404() ) : ?>
        <h1><?php esc_html_e( 'Page not found', 'mojave-wp' ); ?></h1>
        <p><?php esc_html_e( 'Try searching for what you were looking for.', 'mojave-wp' ); ?></p>
        <?php get_search_form(); ?>
    <?php elseif ( is_singular() ) : ?>
        <?php while ( have_posts() ) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <?php if ( is_single() ) : ?>
                    <div class="small"><?php echo esc_html( get_the_date() ); ?></div>
                <?php endif; ?>
                <?php if ( is_front_page() ) : ?>
                    <?php the_title( '<h2 class="entry-title">', '</h2>' ); ?>
                <?php else : ?>
                    <?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
                <?php endif; ?>
                <?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'large' ); endif; ?>
                <div class="entry-content">
                    <?php the_content(); ?>
                    <?php wp_link_pages(); ?>
                </div>
                <?php if ( is_single() ) : ?>
                    <div class="entry-meta"><?php the_category( ', ' ); ?> <?php the_tags( '', ', ' ); ?></div>
                <?php endif; ?>
            </article>
            <?php if ( is_single() ) : the_post_navigation(); endif; ?>
            <?php if ( comments_open() || get_comments_number() ) : comments_template(); endif; ?>
        <?php endwhile; ?>
        <?php if ( is_front_page() && get_option( 'page_for_posts' ) ) : ?>
            <section id="writing">
                <div class="bar"><h2><?php esc_html_e( 'Writing', 'mojave-wp' ); ?></h2>
                <a class="small" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>"><?php esc_html_e( 'All writing →', 'mojave-wp' ); ?></a></div>
                <?php
                $mojave_recent = new WP_Query( array( 'posts_per_page' => 3, 'ignore_sticky_posts' => true ) );
                while ( $mojave_recent->have_posts() ) : $mojave_recent->the_post();
                    get_template_part( 'post-row' );
                endwhile;
                wp_reset_postdata();
                ?>
            </section>
        <?php endif; ?>
    <?php else : ?>
        <section id="writing">
            <div class="bar">
                <?php if ( is_search() ) : ?>
                    <h1 class="listing-title"><?php printf( esc_html__( 'Search results for: %s', 'mojave-wp' ), esc_html( get_search_query( false ) ) ); ?></h1>
                <?php elseif ( is_archive() ) : ?>
                    <?php the_archive_title( '<h1 class="listing-title">', '</h1>' ); ?>
                <?php elseif ( is_front_page() && ! is_paged() ) : ?>
                    <h2><?php esc_html_e( 'Writing', 'mojave-wp' ); ?></h2>
                <?php else : ?>
                    <h1 class="listing-title"><?php esc_html_e( 'Writing', 'mojave-wp' ); ?></h1>
                <?php endif; ?>
            </div>
            <?php if ( is_archive() ) : the_archive_description(); endif; ?>
            <?php if ( have_posts() ) : ?>
                <?php while ( have_posts() ) : the_post(); get_template_part( 'post-row' ); endwhile; ?>
                <?php the_posts_pagination(); ?>
            <?php else : ?>
                <p><?php esc_html_e( 'No posts found.', 'mojave-wp' ); ?></p>
                <?php get_search_form(); ?>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</main>
<?php get_footer(); ?>
