<!doctype html><html <?php language_attributes(); ?>><head><meta charset="<?php bloginfo(
    "charset",
); ?>"><meta name="viewport" content="width=device-width,initial-scale=1"><?php
wp_head();
if (is_front_page()): ?><style id="mojave-portrait">
.identity{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:22px}
.identity h1{margin:0;font-size:clamp(27px,10.4vw,90px)}
#portrait{width:clamp(60px,14vw,100px);height:clamp(60px,14vw,100px);min-width:0;overflow:hidden;border-radius:50%;flex:0 0 clamp(60px,14vw,100px);outline:1px solid #adbe7840}
#portrait img{display:block;width:100%;height:100%;aspect-ratio:1;object-fit:cover;border-radius:50%;filter:grayscale(1);transition:filter .35s ease}
#portrait:focus-visible{outline:2px solid var(--accent);outline-offset:4px}
#portrait[aria-pressed=true] img{filter:grayscale(0)}
@media(hover:hover){#portrait:hover img{filter:grayscale(0)}}
@media(prefers-reduced-motion:reduce){#portrait img{transition:none}}
</style><?php endif;
?></head>
<body <?php body_class(); ?>><?php wp_body_open(); ?>
<main><header><strong>✳</strong><div><?php echo esc_html(
    get_theme_mod("mojave_location", ""),
); ?> &nbsp; <time data-zone="<?php echo esc_attr(
     wp_timezone_string(),
 ); ?>" data-offset="<?php echo (int) wp_timezone()->getOffset(
    new DateTimeImmutable(),
); ?>"></time></div></header>
<?php
$archive = isset($_GET["mojave_writing"]) && is_front_page();
$front = !$archive && is_front_page() && !is_paged();
if ($front): ?>
<div id="intro"><button id="scene" aria-label="Take the motorcycle for a ride"><canvas aria-label="The STRAT rises above the Mojave ridges at sunset, with a motorcycle parked beside the road" width="1440" height="420"></canvas><span>ride →</span></button>
<div class="identity"><h1><?php echo esc_html(
    get_bloginfo("name"),
); ?><i></i></h1>
<?php if (
    $portrait = wp_get_attachment_image(
        get_theme_mod("mojave_photo", 0),
        "medium",
    )
): ?>
<button type="button" id="portrait" aria-label="Show portrait in color" aria-pressed="false"><?php echo $portrait; ?></button>
<?php endif; ?></div>
<?php echo wpautop(
    esc_html(get_theme_mod("mojave_bio", get_bloginfo("description"))),
); ?>
</div>
<?php else: ?><a id="back" href="<?php echo esc_url(
    home_url("/"),
); ?>">← <?php echo esc_html(get_bloginfo("name")); ?></a><?php endif;
?>
<?php
if (is_404()): ?><h1>Page not found</h1>
<?php elseif (!$archive && !$front && is_singular()):
    while (have_posts()):
        the_post(); ?>
<article><?php if (is_single()): ?><div class="small"><?php echo esc_html(
    get_the_date("M j, Y"),
); ?></div><?php endif; ?>
<h1><?php the_title(); ?></h1><?php
the_content();
wp_link_pages();
?></article>
<?php if (is_single()) {
    the_post_navigation();
}
    endwhile;
else:
    $list =
        $archive || $front
            ? new WP_Query([
                "post_type" => "post",
                "post_status" => "publish",
                "posts_per_page" => $archive ? -1 : 3,
                "ignore_sticky_posts" => true,
                "has_password" => false,
            ])
            : $GLOBALS["wp_query"];
    if ($list->have_posts()): ?>
<section id="writing"><div class="bar"><h2><?php echo is_archive()
    ? wp_kses_post(get_the_archive_title())
    : "Writing"; ?></h2>
<?php if ($front): ?><a class="small" href="<?php echo esc_url(
    get_option("page_for_posts")
        ? get_permalink(get_option("page_for_posts"))
        : home_url("/?mojave_writing=1"),
); ?>">All writing →</a><?php endif; ?></div>
<?php
while ($list->have_posts()):
    $list->the_post(); ?>
<a class="row" href="<?php the_permalink(); ?>"><span class="small"><?php echo esc_html(
    get_the_date("M j, Y"),
); ?></span><?php the_title(); ?><b>↗</b></a>
<?php
endwhile;
wp_reset_postdata();
if (!$front && !$archive) {
    the_posts_pagination();
}
?></section>
<?php elseif (!$front): ?><p>No posts found.</p><?php endif;
endif;
$signup = esc_url(get_theme_mod("mojave_newsletter", ""));
if (
    $signup &&
    !is_404()
): ?><aside><a href="<?php echo $signup; ?>">Subscribe to the newsletter ↗</a></aside><?php endif;
?>
<footer><nav><ul><?php wp_nav_menu([
    "theme_location" => "footer",
    "fallback_cb" => false,
    "container" => false,
    "items_wrap" => '%3$s',
    "depth" => 1,
]); ?></ul></nav><button id="tone" aria-label="Cycle desert colors">Olive</button></footer></main>
<?php wp_footer(); ?></body></html>