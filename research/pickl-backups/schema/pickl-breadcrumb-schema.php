<?php
/**
 * Plugin Name: Pickl - Breadcrumb schema
 * Description: Adds schema.org BreadcrumbList JSON-LD (no visible breadcrumbs, by decision 20 Nov 2026) to every market page below the market home, built from the URL: /ae/dubai/motor-city/ -> Pickl UAE > Dubai > <page title>. Market names come from the `country` taxonomy, cities from the `city` taxonomy, other segments (journal, menu...) from the page of that slug, the last step from the current page title. If any segment can't be named, nothing is output (never guesses). No market or city lists in code. Added 20 Nov 2026.
 */

if (!defined('ABSPATH')) exit;

add_action('wp_footer', function () {
    if (is_admin() || is_feed() || is_404() || is_search()) return;

    $path = trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
    if ($path === '') return;
    $segs = explode('/', $path);
    if (count($segs) < 2) return; // market home or a page outside the market folders

    $country = get_term_by('slug', $segs[0], 'country');
    if (!$country || is_wp_error($country)) return; // not a market folder (old standalone pages etc.)

    $clean = function ($s) { return trim(preg_replace('/[\s\x{00A0}]+/u', ' ', wp_strip_all_tags(html_entity_decode((string) $s, ENT_QUOTES, 'UTF-8')))); };

    $current = '';
    if (is_singular()) $current = get_the_title(get_queried_object_id());
    elseif (is_tax() || is_category() || is_tag()) $current = single_term_title('', false);
    $current = $clean($current);
    if ($current === '') return;

    $items = [];
    $acc = '';
    $last = count($segs) - 1;
    foreach ($segs as $i => $seg) {
        $acc .= $seg . '/';
        if ($i === 0) {
            $name = 'Pickl ' . $country->name;
        } elseif ($i === $last) {
            $name = $current;
        } else {
            $name = '';
            $city = get_term_by('slug', $seg, 'city');
            if ($city && !is_wp_error($city)) $name = $city->name;
            if ($name === '') { $page = get_page_by_path($seg); if ($page) $name = get_the_title($page); }
            $name = $clean($name);
            if ($name === '') return; // unknown segment: output nothing rather than guess
        }
        $items[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $name, 'item' => home_url('/' . $acc)];
    }

    $schema = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $items];
    echo "\n<script type=\"application/ld+json\" class=\"pickl-breadcrumb-schema\">" . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>\n";
}, 99);
