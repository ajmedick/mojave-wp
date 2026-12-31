# Mojave WP 2.0 Roadmap

**Install. Personalize. Publish.**

Mojave is a free, GPL-licensed, lightweight WordPress theme for writers, founders, developers, and independent creators. It is a small open-source side project, built for enjoyment and to give back to the WordPress community. There are no release deadlines or promises of ongoing support.

## Product principles

- Aim for a useful site in under five minutes after activation.
- Zero required plugins, accounts, build steps, or external services.
- Use native WordPress settings, the Customizer, menus, and the block editor wherever possible.
- Make sensible defaults do the work; expose only options that users genuinely need.
- Preserve Mojave's personality: the ASCII desert, motorcycle, typography, and Olive, Field, and Night palettes.
- Keep it free and open source. No upsells or tracking.
- Prefer accessibility, readability, compatibility, and performance over feature count.

## Before 2.0

- [ ] Wait for feedback on the v1.1.0 WordPress.org submission: [review ticket #308660](https://themes.trac.wordpress.org/ticket/308660).
- [ ] Resolve required review findings in a small maintenance release, if needed.
- [ ] Test the theme on a fresh WordPress installation, with both latest-posts and static-homepage configurations.
- [ ] Gather feedback from real users before deciding what earns a place in 2.0.

## Priority 1: Make it easier to personalize

- [ ] Add a default palette selector to the native Customizer. Preserve the optional visitor-side palette switcher and its saved preference.
- [ ] Support the native WordPress custom logo, alongside the existing site title, tagline, introduction, and optional portrait.
- [ ] Make the desert scene and motorcycle animation optional, with accessible defaults and reduced-motion support.
- [ ] Improve the existing footer menu with straightforward social links using native menus: X, GitHub, LinkedIn, Instagram, RSS, and email.
- [ ] Review Customizer labels, defaults, and previews so a first-time user can understand them without reading documentation.

## Priority 2: A few distinct starting points

- [ ] Explore three lightweight homepage configurations: personal site, writing-first blog, and minimalist portfolio. Use native page templates or block patterns rather than a custom layout builder.
- [ ] Offer up to three curated typography combinations using system fonts or properly licensed, locally hosted fonts.
- [ ] Add a small set of useful native block patterns or styles for introductions, quotes, featured content, and project links.
- [ ] Add editor styling so typography and content spacing in the block editor closely match the published site.

These are candidates, not commitments. A configuration should be dropped if it creates too much complexity or duplicates ordinary WordPress functionality.

## Priority 3: Polish and reliability

- [ ] Check responsive layouts at phone, tablet, and desktop widths.
- [ ] Test keyboard navigation, visible focus, contrast in all palettes, screen-reader labels, and reduced motion.
- [ ] Test posts, pages, archives, search, pagination, comments, featured images, protected posts, and 404 pages using representative WordPress content.
- [ ] Verify upgrades preserve existing content and user settings, and do not unexpectedly replace a homepage layout or color selection.
- [ ] Keep CSS and JavaScript small, avoid external requests, and check performance on a clean install.
- [ ] Rerun Theme Check and relevant WordPress theme unit tests before packaging each directory release.
- [ ] Update the README, changelog, screenshots, and version metadata; publish a matching GitHub release when ready.

## Not on the roadmap

- Proprietary page builders, shortcode systems, or custom admin dashboards.
- Large template libraries, endless typography choices, or complicated visual settings.
- Mandatory widgets, plugins, signups, telemetry, or external font requests.
- Paid tiers, premium feature gates, or AI features without a clear user benefit.
- Promises to build every requested feature.

## A simple release test

A new user should be able to activate Mojave, set a site title and introduction, choose a palette, add a few links, and publish a post without a tutorial, plugin installation, or editing code. Test this flow on a clean WordPress install. If a change makes it harder, reconsider the change.

## Working on the project

Pick any unchecked item when time and interest allow. Keep changes small and testable. The current theme already supports a configurable introduction and portrait, visitor-controlled palettes, a footer menu, and native Reading settings; build on those features rather than replacing them.

This roadmap is a living wishlist, not a schedule. Contributions and feedback are welcome through GitHub issues.
