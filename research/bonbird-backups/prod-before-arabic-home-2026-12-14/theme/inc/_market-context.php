<?php

/* ==========================================================================
   MARKET CONTEXT — resolves the CURRENT market for the current request
   (ARCHITECTURE.md §3a, LOCKED)

   Pure WordPress/ACF functions only — no Timber API calls in this file, so
   a future Timber v2 migration never has to touch it (v2-isolation rule,
   ARCHITECTURE.md §13). The one line that hands this to Twig lives in
   inc/_init-timber.php's add_to_context().

   This is also the fix for the get_home_url() bug in
   inc/_navigation-menus.php: that function always prepends the site's
   single global root, which is wrong for a market like Oman whose home is
   `/oman/`. Every link that needs a market-aware root should build off
   current_market.home_url instead.
   ========================================================================== */

/**
 * The DEFAULT / FALLBACK market term.
 *
 * Two distinct ideas used to share one flag, and the ISO migration forced them
 * apart:
 *
 *   is_default_root   — "this market is served at the site root" (no /xx/ prefix)
 *   is_default_market — "this market is the hreflang x-default and the fallback
 *                        when a request resolves to no market"
 *
 * They were the same thing only while UAE sat at the root. Now every market is
 * prefixed (/ae/, /om/, /qa/, /pk/) so `is_default_root` is false everywhere —
 * but something must still be x-default, or Google gets a cluster with no
 * fallback and drops the signal. Turning off is_default_root without this
 * separation is exactly what removed x-default from all four markets.
 *
 * Falls back to is_default_root so a site that still roots a market keeps
 * working unchanged.
 */
function bonbird_get_default_market_term()
{
    $terms = bonbird_get_market_terms();

    if (!function_exists('get_field')) {
        return null;
    }

    foreach ($terms as $term) {
        if (get_field('is_default_market', $term)) {
            return $term;
        }
    }

    // Legacy shape: a market served at the root was implicitly the default.
    foreach ($terms as $term) {
        if (get_field('is_default_root', $term)) {
            return $term;
        }
    }

    return null;
}

/**
 * Build the full market data object (display name, currency, home_url,
 * etc.) from a market taxonomy term.
 */
function bonbird_build_market_object($term)
{
    if (!$term || is_wp_error($term)) {
        return null;
    }

    $has_acf    = function_exists('get_field');
    $is_default = $has_acf ? (bool) get_field('is_default_root', $term) : false;
    $base_path  = $is_default ? '' : '/' . $term->slug;

    return array(
        'slug'            => $term->slug,
        'term_id'         => $term->term_id,
        'display_name'    => ($has_acf ? get_field('display_name', $term) : '') ?: $term->name,
        'is_default_root' => $is_default,
        'is_live'         => $has_acf ? (bool) get_field('is_live', $term) : true,
        'hreflang_region' => $has_acf ? get_field('hreflang_region', $term) : '',
        'currency'        => $has_acf ? get_field('currency', $term) : '',
        'contact_email'   => $has_acf ? get_field('contact_email', $term) : '',
        'order_platforms' => $has_acf ? (get_field('order_platforms', $term) ?: array()) : array(),
        'social_links'    => bonbird_build_market_social_links($term),
        // One shared Mailchimp list sitewide; markets are segmented by this tag
        // alone. Lives on the market (not per block) so every sign-up form —
        // home, Philosophy, anything added later — segments identically without
        // the tag having to be re-entered on each block in each market.
        'mailchimp_tag'   => $has_acf ? (string) get_field('mailchimp_tag', $term) : '',
        // The bp-menu plugin's country key (uae/oman/qatar/pakistan). Its
        // vocabulary is separate from our ISO URL slug (ae/om/qa/pk), so the
        // menu shortcode must be built from THIS, not the slug. Falls back to
        // the slug when unset (so pre-ISO behaviour still works).
        'menu_market_key' => ($has_acf ? (string) get_field('menu_market_key', $term) : '') ?: $term->slug,
        // Per-market allergen guide override (empty = use the site-wide default
        // in the tab matrix). Lets one market carry a different guide — e.g.
        // Pakistan keeping its own version while every other market shares the
        // current one — as CONFIG, not a hardcoded market branch (§12).
        'allergen_guide'  => $has_acf ? (string) get_field('allergen_guide', $term) : '',
        'base_path'       => $base_path,
        'home_url'        => home_url($base_path . '/'),
    );
}

/**
 * Social links for a market: the market's own account where one is set,
 * otherwise the global Site Options link.
 *
 * REPLACES Elementor snippet 523 ("Pakistan Landing Socials"), which was
 * PUBLISHED and active: a <script> on `include/singular/page/517` that
 * queried `.c-footer__social-links` and rewrote each <a href> to the
 * @bonbird.pk accounts.
 *
 * That hack was a cutover-blocking regression twice over. It dies with
 * Elementor, and it only ever patched the FOOTER on ONE page id — the header
 * menu panel and the Contact page kept showing UAE accounts to Pakistani
 * users the whole time. Deriving the links from the market registry fixes
 * both: correct everywhere, and a new market is a config row (§12), not a
 * page-id-targeted script.
 *
 * Shape matches the global ACF option (`{url, title}`) so templates can use
 * one expression for both.
 */
function bonbird_build_market_social_links($term)
{
    $networks = array('facebook', 'instagram', 'tiktok');
    $out      = array();
    $has_acf  = function_exists('get_field');

    foreach ($networks as $network) {
        $field  = $network . '_link';
        $global = $has_acf ? get_field($field, 'option') : null;

        // Market override is a plain URL field; the global is an ACF link
        // array. Normalise both to {url, title}.
        $override = ($has_acf && $term) ? trim((string) get_field($field, $term)) : '';

        if ($override !== '') {
            $out[$network] = array(
                'url'   => $override,
                'title' => ucfirst($network),
            );
            continue;
        }

        if (is_array($global) && !empty($global['url'])) {
            $out[$network] = array(
                'url'   => $global['url'],
                'title' => !empty($global['title']) ? $global['title'] : ucfirst($network),
            );
            continue;
        }

        if (is_string($global) && trim($global) !== '') {
            $out[$network] = array(
                'url'   => trim($global),
                'title' => ucfirst($network),
            );
        }
        // else: omitted entirely, so the template's {% if %} hides it
        // rather than rendering an empty link (§3a existence-gating).
    }

    return $out;
}

/**
 * Resolve the market for the CURRENT request.
 *
 * - Posts (Journal): market comes directly from the assigned `market` term.
 * - Pages: market is DERIVED from the top-level ancestor's slug matched
 *   against registered market terms — never from a tag on the page itself,
 *   so the URL and the market can never disagree (§3a).
 * - Anything else (front page, no match): falls back to the default-root
 *   market (UAE).
 */
function bonbird_resolve_current_market()
{
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }

    $term = null;

    if (is_singular('post')) {
        $post_terms = get_the_terms(get_queried_object_id(), 'market');
        if ($post_terms && !is_wp_error($post_terms)) {
            $term = $post_terms[0];
        }
    } elseif (is_page()) {
        $post_id     = get_queried_object_id();
        $ancestors   = get_post_ancestors($post_id);
        $top_id      = $ancestors ? end($ancestors) : $post_id;
        $top_slug    = get_post_field('post_name', $top_id);
        $matched     = get_term_by('slug', $top_slug, 'market');
        if ($matched && !is_wp_error($matched)) {
            $term = $matched;
        }
    }

    if (!$term) {
        $term = bonbird_get_default_market_term();
    }

    $cache = bonbird_build_market_object($term);
    return $cache;
}

/**
 * Is the page being viewed a market's HOME page?
 *
 * True for the default-root market's home (UAE at `/`, §2a) and for every
 * other market's root page (`/oman/`, `/qatar/`, …).
 *
 * Exists because base.twig previously decided this with:
 *
 *     is_front_page() or is_page(['Home','Home New'])
 *
 * — a 2023 leftover that matched on PAGE TITLE. Two problems: the title list is
 * exactly the kind of hardcoding §12 forbids (a new market means editing a
 * template), and it was already dead — the UAE front page is titled "Final Home
 * New", so only is_front_page() ever matched it. The consequence was that the
 * international home pages got no `is-home` body class, and behaviours/_header.js
 * gates the ENTIRE preloader sequence on `document.querySelector('.is-home')` —
 * so Oman/Qatar/Pakistan silently lost the walking-Bonnie loader, the logo Flip
 * scroll transition and the header fade-in.
 *
 * Derived from the market registry instead: a market home is a TOP-LEVEL page
 * whose slug matches a `market` term. Onboarding a market needs no template edit.
 */
function bonbird_is_market_home()
{
    if (is_front_page()) {
        return true;
    }

    if (!is_page()) {
        return false;
    }

    $post_id = get_queried_object_id();

    // A market's home is always top-level; /oman/games/ must not qualify.
    if (wp_get_post_parent_id($post_id)) {
        return false;
    }

    $term = get_term_by('slug', get_post_field('post_name', $post_id), 'market');

    return $term && !is_wp_error($term);
}
