<?php
/**
 * Plugin Name: Pickl - Page schema cleanup
 * Description: Rank Math marks every WordPress Page as an Article with a Person author. Pages (home, menu, about, franchise, FAQs...) are not articles: keep Organization, WebSite and WebPage, drop the Article and Person nodes. Journal posts (BlogPosting) and venue pages (FastFoodRestaurant) are untouched. Added 20 Nov 2026.
 */
add_filter('rank_math/json_ld', function ($data) {
    if (!is_page() || !is_array($data)) return $data;
    $drop = [];
    foreach ($data as $key => $node) {
        $type = is_array($node) ? ($node['@type'] ?? '') : '';
        $types = (array) $type;
        if (array_intersect($types, ['Article', 'NewsArticle', 'BlogPosting', 'Person'])) $drop[] = $key;
    }
    foreach ($drop as $key) unset($data[$key]);
    foreach ($data as $key => $node) {
        if (is_array($node) && in_array('WebPage', (array) ($node['@type'] ?? ''), true)) unset($data[$key]['author']);
    }
    return $data;
}, 99);
