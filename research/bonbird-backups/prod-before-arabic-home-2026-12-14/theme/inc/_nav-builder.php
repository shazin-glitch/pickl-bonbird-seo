<?php

/* ==========================================================================
   NAV BUILDER — turns the tab matrix into an existence-gated, market-aware
   list of links for the CURRENT request (ARCHITECTURE.md §3a).

   Replaces the old positional slice(0,7)/slice(4,1) pattern in
   _header.twig/_footer.twig, which had no idea what each item WAS, only
   where it happened to sit in a hand-built WP menu — confirmed broken
   against real data: today's actual "Header" menu has Philosophy at
   position 5, so the old order-button slice(4,1) hack was silently
   grabbing Philosophy, not an order link.
   ========================================================================== */

/**
 * Resolve a single tab's URL for the given market, or null if it doesn't
 * exist yet (existence gate — no dead links).
 */
function bonbird_resolve_tab_url($tab, $market)
{
    if (!empty($tab['fixed_url'])) {
        // A fixed_url tab may name a market-registry field (`market_url_field`)
        // whose value, when set on the CURRENT market, replaces the default URL
        // — e.g. Pakistan pointing the Allergens link at its own guide. Empty
        // (every other market) falls through to the shared default. Adding a
        // per-market guide is then a config value, never a code edit (§12).
        if (!empty($tab['market_url_field']) && $market && !empty($market[$tab['market_url_field']])) {
            return $market[$tab['market_url_field']];
        }
        return $tab['url'];
    }

    if (empty($tab['market_aware'])) {
        // Single shared page regardless of market (e.g. Careers, legal pages).
        $page = get_page_by_path($tab['slug']);
        return $page ? get_permalink($page) : null;
    }

    if (!$market) {
        return null;
    }

    if ($tab['slug'] === '') {
        // "Home" tab: the market's own root/container page.
        if (!empty($market['is_default_root'])) {
            return $market['home_url'];
        }
        $page = get_page_by_path($market['slug']);
        return $page ? get_permalink($page) : null;
    }

    $path = !empty($market['is_default_root'])
        ? $tab['slug']
        : trim($market['base_path'], '/') . '/' . $tab['slug'];

    $page = get_page_by_path($path);
    return $page ? get_permalink($page) : null;
}

/**
 * Resolve a single tab's URL by its key, regardless of placement. Used for tabs
 * like 'order' that are deliberately excluded from bonbird_build_nav()'s
 * header/footer loops because they render as their own button/block, not a
 * plain text nav link.
 *
 * Existence-gated like every other tab: returns null (never a dead link) if
 * the market has no page for it yet.
 *
 * @param string      $key    Tab key from the matrix.
 * @param string|null $market Market SLUG to resolve for. Defaults to the market
 *                            of the current request. Pass an explicit slug when
 *                            resolving outside a normal page render — WP-CLI,
 *                            migrations, or when building a link for a DIFFERENT
 *                            market than the one being viewed (e.g. repairing a
 *                            Pakistan post's links). Without this the function
 *                            silently fell back to the default-root market in
 *                            any CLI context, which would have rewritten every
 *                            market's links to the UAE.
 */
function bonbird_get_tab_url($key, $market = null)
{
    if ($market === null) {
        $market_obj = bonbird_resolve_current_market();
    } else {
        $term = get_term_by('slug', $market, 'market');
        if (!$term || is_wp_error($term)) {
            return null;
        }
        $market_obj = bonbird_build_market_object($term);
    }

    foreach (bonbird_get_tab_matrix() as $tab) {
        if ($tab['key'] === $key) {
            return bonbird_resolve_tab_url($tab, $market_obj);
        }
    }

    return null;
}

/**
 * Build the nav array for a given placement ('header' or 'footer').
 * Tabs marked placement => 'both' appear in either.
 */
function bonbird_build_nav($placement)
{
    $market = bonbird_resolve_current_market();
    $links  = array();

    foreach (bonbird_get_tab_matrix() as $tab) {
        if ($tab['placement'] !== $placement && $tab['placement'] !== 'both') {
            continue;
        }

        $url = bonbird_resolve_tab_url($tab, $market);
        if (!$url) {
            continue; // existence-gated: tab not built for this market yet
        }

        $links[] = array(
            'title'      => $tab['label'],
            'link'       => $url,
            'key'        => $tab['key'],
            'footer_col' => isset($tab['footer_col']) ? (int) $tab['footer_col'] : 0,
        );
    }

    return $links;
}

/**
 * Footer nav grouped into its display columns, keyed by column number.
 *
 * The footer previously sliced the flat nav by fixed offsets —
 * slice(0,3) / slice(3,2) / slice(5,2) / slice(7,2) — which only produces the
 * intended 3/2/2/2 layout while there are exactly 9 items in exactly that
 * order. The nav is existence-gated (§3a), so the moment ANY market lacks a
 * footer tab the list shortens and every subsequent column silently shifts:
 * legal links slide into the brand column, the last column empties. All four
 * markets happen to have all 9 tabs today, so this was latent, not visible —
 * which is precisely how the header's old slice(4,1) survived long enough to
 * ship "Philosophy" as the order button.
 *
 * Column membership is now declared per tab (`footer_col` in the matrix), so
 * grouping is data, not arithmetic on a position. A missing tab leaves a
 * slightly shorter column instead of corrupting every column after it.
 */
function bonbird_build_footer_columns()
{
    $columns = array();

    foreach (bonbird_build_nav('footer') as $item) {
        $col = $item['footer_col'] ?: 2;   // default: the first link column
        $columns[$col][] = $item;
    }

    ksort($columns);

    return $columns;
}
