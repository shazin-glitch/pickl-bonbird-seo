<?php
/**
 * Plugin Name: Pickl - Menu schema
 * Description: Adds schema.org Menu JSON-LD to every market menu page (/ae/menu/, /sa/menu/, /qa/menu/ ...). It reads the market the [pickl_menu] shortcode actually rendered and uses the Pickl Menu plugin's own data rules (visible items, per-country descriptions, prices, currency), so the schema always matches what is on the page and a new market added in the plugin needs no code change here. Outputs nothing if the plugin or any method is missing. Added 20 Nov 2026.
 */

if (!defined('ABSPATH')) exit;

final class Pickl_Menu_Schema {
    private static $country = null;

    public static function init() {
        add_filter('do_shortcode_tag', array(__CLASS__, 'capture'), 10, 3);
        add_action('wp_footer', array(__CLASS__, 'output'), 99);
    }

    // Remember which market's menu the page rendered.
    public static function capture($output, $tag, $attr) {
        if (self::$country === null && strpos($tag, 'pickl_menu') === 0) {
            $country = is_array($attr) && !empty($attr['country']) ? $attr['country'] : '';
            if ($country === '' && $tag !== 'pickl_menu') $country = substr($tag, strlen('pickl_menu_'));
            self::$country = $country !== '' ? $country : 'uae';
        }
        return $output;
    }

    private static function call($method, array $args = array()) {
        $m = new ReflectionMethod('Pickl_Menu_Plugin', $method);
        return $m->invokeArgs(null, $args);
    }

    private static function clean($text) {
        return trim(preg_replace('/\s+/', ' ', wp_strip_all_tags(html_entity_decode((string) $text, ENT_QUOTES, 'UTF-8'))));
    }

    private static function offers($raw, $item, $country, $currency) {
        $raw = trim(self::clean($raw));
        if (preg_match('/^(\d+(?:\.\d+)?)(?:\s*[A-Z]{3})?$/', $raw, $m)) {
            return array('@type' => 'Offer', 'price' => $m[1], 'priceCurrency' => $currency);
        }
        if (preg_match('/^(\d+(?:\.\d+)?)\s*\|\s*(\d+(?:\.\d+)?)$/', $raw, $m)) {
            $labels = self::call('price_tier_labels', array($item, $country));
            return array(
                array('@type' => 'Offer', 'name' => $labels[0], 'price' => $m[1], 'priceCurrency' => $currency),
                array('@type' => 'Offer', 'name' => $labels[1], 'price' => $m[2], 'priceCurrency' => $currency),
            );
        }
        return null; // add-ons like "+2 each" or text prices: no offer
    }

    private static function image($item) {
        $url = get_post_meta($item->ID, '_ssm_item_image_url', true);
        if (!$url) $url = get_the_post_thumbnail_url($item->ID, 'medium_large');
        return $url ? esc_url_raw($url) : '';
    }

    public static function output() {
        if (self::$country === null || !class_exists('Pickl_Menu_Plugin')) return;
        try {
            $country = self::call('normalize_country', array(self::$country));
            $countries = self::call('countries');
            $currency = $countries[$country]['currency'] ?? '';
            $label = $countries[$country]['label'] ?? '';
            $categories = self::call('get_categories', array($country));
            $grouped = self::call('get_items_grouped_by_category', array($country));
            list($categories, $grouped) = self::call('dedupe_render_data', array($categories, $grouped));

            $sections = array();
            foreach ($categories as $category) {
                $items = array();
                foreach ($grouped[$category->ID] ?? array() as $item) {
                    if (!self::call('item_enabled_for_country', array($item->ID, $country))) continue;
                    $raw_price = (string) self::call('item_price_for_country', array($item, $country));
                    if (trim($raw_price) === '' && !self::call('item_can_show_without_price', array($item, $country))) continue;

                    $menu_item = array('@type' => 'MenuItem', 'name' => self::clean(self::call('display_item_title', array($item->post_title))));
                    $desc = self::clean(self::call('item_description_for_country', array($item, $country)));
                    if ($desc !== '') $menu_item['description'] = $desc;
                    $img = self::image($item);
                    if ($img) $menu_item['image'] = $img;
                    $offers = $currency ? self::offers($raw_price, $item, $country, $currency) : null;
                    if (!$offers) continue; // option panels (build options, heat levels, add-ons) are not dishes
                    $menu_item['offers'] = $offers;
                    $items[] = $menu_item;
                }
                if (!$items) continue;
                $section = array('@type' => 'MenuSection', 'name' => self::clean($category->post_title));
                $note = self::clean(self::call('category_note_for_country', array($category->ID, $country)));
                if ($note !== '') $section['description'] = $note;
                $section['hasMenuItem'] = $items;
                $sections[] = $section;
            }
            if (!$sections) return;

            global $wp;
            $url = trailingslashit(home_url($wp->request ?? ''));
            $schema = array(
                '@context' => 'https://schema.org',
                '@type' => 'Menu',
                '@id' => $url . '#menu',
                'name' => trim('Pickl menu ' . $label),
                'url' => $url,
                'hasMenuSection' => $sections,
            );
            echo "\n<script type=\"application/ld+json\" class=\"pickl-menu-schema\">" . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>\n";
        } catch (Throwable $e) {
            return; // never break the page over schema
        }
    }
}
Pickl_Menu_Schema::init();
