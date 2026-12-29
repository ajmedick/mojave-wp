<?php
add_action("after_setup_theme", function () {
    register_nav_menu("footer", "Footer links");
    add_theme_support("title-tag");
    add_theme_support("automatic-feed-links");
    add_theme_support("post-thumbnails");
});
add_action("wp_enqueue_scripts", function () {
    wp_enqueue_style("mojave", get_stylesheet_uri(), [], "1.0.0");
    wp_enqueue_script(
        "mojave",
        get_theme_file_uri("mojave.js"),
        [],
        "1.0.0",
        true,
    );
});

add_action("customize_register", function ($c) {
    foreach (
        [
            "bio" => "Introduction",
            "location" => "Location",
            "newsletter" => "Newsletter signup URL",
        ]
        as $key => $label
    ) {
        $c->add_setting("mojave_" . $key, [
            "sanitize_callback" =>
                $key === "newsletter"
                    ? "esc_url_raw"
                    : "sanitize_textarea_field",
        ]);
        $c->add_control("mojave_" . $key, [
            "section" => "title_tagline",
            "label" => $label,
            "type" => $key === "bio" ? "textarea" : "text",
        ]);
    }
    $c->add_setting("mojave_photo", ["sanitize_callback" => "absint"]);
    $c->add_control(
        new WP_Customize_Media_Control($c, "mojave_photo", [
            "section" => "title_tagline",
            "label" => "Portrait",
            "mime_type" => "image",
        ]),
    );
});
