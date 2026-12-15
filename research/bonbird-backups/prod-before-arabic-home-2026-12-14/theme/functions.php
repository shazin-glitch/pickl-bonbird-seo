<?php

/* ==========================================================================
   TIMBER
   ========================================================================== */

require get_template_directory() . '/inc/_init-timber.php';

/* ==========================================================================
      ENQUEUE RESOURCES
      ========================================================================== */

require get_template_directory() . '/inc/_enqueue-resources.php';

/* ==========================================================================
      CLEAN WP HEAD
      ========================================================================== */

require get_template_directory() . '/inc/_clean-wp-head.php';

/* ==========================================================================
      REGISTER NAVIGATION MENUS
      ========================================================================== */

require get_template_directory() . '/inc/_navigation-menus.php';

/* ==========================================================================
   GUTENBURG BLOCKS
   ========================================================================== */

require get_template_directory() . '/inc/_wp-blocks.php';

/* ==========================================================================
      REGISTER ACF PRO OPTION PAGES
      ========================================================================== */

require get_template_directory() . '/inc/_acf-option-pages.php';

/* ==========================================================================
      REGISTER Remove Admin bar
      ========================================================================== */

require get_template_directory() . '/inc/_remove-admin-bar.php';

/* ==========================================================================
      REGISTER Custom post type
      ========================================================================== */

require get_template_directory() . '/inc/_custom_post_type_menu.php';

/* ==========================================================================
      MARKET REGISTRY + CONTEXT (ARCHITECTURE.md §3a)
      ========================================================================== */

require get_template_directory() . '/inc/_market-registry.php';
add_action('init', 'bonbird_register_market_taxonomy');

require get_template_directory() . '/inc/_market-context.php';

/* Menu <-> market registry bridge — makes bp-menu markets config-driven. */
require get_template_directory() . '/inc/_menu-markets.php';

require get_template_directory() . '/inc/_tab-matrix.php';
require get_template_directory() . '/inc/_nav-builder.php';

/* ==========================================================================
      FRANCHISE LEAD FORM (ARCHITECTURE.md §6, §14 Phase 2)
      ========================================================================== */

require get_template_directory() . '/inc/_franchise-form.php';
require get_template_directory() . '/inc/_franchise-i18n.php'; // ?lang=ko etc. on the franchise page (Dec 2026)

/* Lead → Google Sheet sync (shared tick-box tracker for the franchise team). */
require_once get_template_directory() . '/inc/_sheet-sync.php';

/* Lead → Franchise Leads tool (internal Node app /api/ingest). Dormant until the
   FRANCHISE_LEADS_INGEST_* constants are set in wp-config; sibling to the Sheet push. */
require_once get_template_directory() . '/inc/_leads-ingest.php';

/* ==========================================================================
      JOURNAL / BLOG — per-market URLs (ARCHITECTURE.md §8, §14 Phase 2)
      ========================================================================== */

require get_template_directory() . '/inc/_journal.php';

/* ==========================================================================
      SEO — hreflang cluster (ARCHITECTURE.md §7, §14 Phase 3)
      ========================================================================== */

require get_template_directory() . '/inc/_hreflang.php';

/* ==========================================================================
      SEO — 301 redirect map (ARCHITECTURE.md §7, §14 Phase 4)
      Highest-SEO-risk artifact — see inc/_redirect-map.php before editing.
      ========================================================================== */

require get_template_directory() . '/inc/_redirects.php';

/* ==========================================================================
      RESPONSIVE IMAGES — srcset helpers. Templates otherwise output the
      FULL-SIZE original; see inc/_images.php.
      ========================================================================== */

require get_template_directory() . '/inc/_images.php';

/* ==========================================================================
      CSV SAFETY — shared formula-injection guard for every export.
      MUST load before _game-scores.php / _competition-entries.php, which both
      call bonbird_fputcsv().
      ========================================================================== */

require get_template_directory() . '/inc/_csv.php';

/* ==========================================================================
      GAME SCORES — market-aware storage + leaderboard (ARCHITECTURE.md §9)
      Ported out of WPCode snippet #1020, which is now disabled. Do not
      re-enable that snippet: it would double-register the CPT and routes.
      ========================================================================== */

require get_template_directory() . '/inc/_game-scores.php';

/* ==========================================================================
      COMPETITIONS / CAMPAIGNS — entry storage, export, random draw
      Registry: inc/_competitions-config.php (adding a campaign = one entry).
      Storage is the RECORD; the notification email is not.
      ========================================================================== */

require get_template_directory() . '/inc/_competition-entries.php';

/* ==========================================================================
      CONTACT FORM — per-market recipient from the market registry.
      Stores before it emails; see inc/_contact-form.php.
      ========================================================================== */

require get_template_directory() . '/inc/_contact-form.php';

/* ==========================================================================
      THE NEST (SEO engine) — register Yoast meta keys for REST writes.
      Ported from WPCode snippet 37865, which dies with the plugin.
      ========================================================================== */

require get_template_directory() . '/inc/_nest-integration.php';

/* ==========================================================================
      ORGANIZATION SCHEMA (JSON-LD) — market-aware, derived from the registry.
      Moved out of the header-footer plugin's `hefo` option, where areaServed
      omitted PK and sameAs ignored Pakistan's own accounts.
      ========================================================================== */

require get_template_directory() . '/inc/_schema.php';

/* ==========================================================================
      GOOGLE TAG MANAGER — theme-owned so analytics is not hostage to the
      "Head, Footer and Post Injections" plugin, which the cutover removes.
      ========================================================================== */

require get_template_directory() . '/inc/_analytics.php';

/* ==========================================================================
      DATA-DRIVEN PAGE TEMPLATES (Phase 2) — helpers for the Bonbird Location /
      Bonbird Product page templates: market-aware tiles, venue map embeds, and
      the FAQ-from-post_content splitter (accordion + FAQPage JSON-LD). New
      pages render from ACF data + post_content; the 13 original UAE pages keep
      their static generated twigs. See inc/_page-builder.php.
      ========================================================================== */

require get_template_directory() . '/inc/_page-builder.php';

/* ==========================================================================
      NEWSLETTER SIGNUP → Yolk integrations pipeline (+ Como). Replaces the
      direct-to-Mailchimp form post: the browser posts to admin-ajax, WordPress
      forwards to the pipeline server-side (credentials stay in wp-config.php,
      never in the page). Needs YOLK_SIGNUP_* + YOLK_CF_* constants in
      wp-config.php to actually deliver. See inc/_yolk-signup.php + Adam's
      SETUP-wordpress.md.
      ========================================================================== */

require_once get_template_directory() . '/inc/_yolk-signup.php';
