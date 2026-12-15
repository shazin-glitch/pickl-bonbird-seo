<?php
// Pickl DEV only. Fills the Cairo city hub + 9 Egypt venue pages from spec.json. Prints a JSON backup of every field first.
$dir = getenv('BDIR');
$spec = json_decode(file_get_contents("$dir/spec.json"), true);
$img = function ($v) {
    if (is_int($v) || ctype_digit((string) $v)) return (int) $v;
    if (!$v) return '';
    $q = get_posts(['post_type' => 'attachment', 'post_status' => 'any', 'meta_key' => '_pickl_ig_code', 'meta_value' => substr($v, 3), 'numberposts' => 1, 'fields' => 'ids']);
    if (!$q) { echo "NOIMG $v\n"; return ''; }
    return (int) $q[0];
};
$backup = ['venues' => [], 'hub' => null];
foreach ($spec['venues'] as $v) {
    $id = (int) $v['id'];
    if (get_post_type($id) !== 'location' || stripos(get_the_title($id), $v['check']) === false) { echo "WRONG POST {$v['slug']} $id\n"; continue; }
    $bk = ['_thumb' => get_post_thumbnail_id($id), 'map_lat' => get_post_meta($id, 'map_lat', true), 'map_lng' => get_post_meta($id, 'map_lng', true)];
    foreach (['hero_heading','hero_description','address','venue_sections','getting_here_heading','getting_here_body','venue_faqs','venue_order_url'] as $k) $bk[$k] = get_field($k, $id, false);
    foreach (['rank_math_title','rank_math_description','rank_math_focus_keyword'] as $k) $bk[$k] = get_post_meta($id, $k, true);
    $backup['venues'][$v['slug']] = ['id' => $id, 'fields' => $bk];
}
$hub = $spec['hub'];
$existing = get_term_by('slug', $hub['slug'], 'city');
$backup['hub'] = $existing ? ['exists' => $existing->term_id] : ['exists' => false];
file_put_contents("$dir/backup.json", wp_json_encode($backup, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES));
echo "BACKUP_BYTES " . filesize("$dir/backup.json") . "\n";

foreach ($spec['venues'] as $v) {
    $id = (int) $v['id'];
    if (get_post_type($id) !== 'location' || stripos(get_the_title($id), $v['check']) === false) continue;
    $rows = [];
    foreach ($v['sections'] as $s) $rows[] = ['heading' => $s['heading'], 'body' => wpautop($s['body']), 'image' => $img($s['image']), 'image_focus' => '', 'items' => []];
    update_field('hero_heading', $v['hero_h'], $id);
    update_field('hero_description', $v['hero'], $id);
    update_field('address', $v['address'], $id);
    update_field('field_pickl_venue_sections', $rows, $id);
    update_field('field_pickl_venue_here_h', $v['gh'], $id);
    update_field('field_pickl_venue_here_b', wpautop($v['gb']), $id);
    update_field('venue_faqs', $v['faqs'], $id);
    if ($v['order'] !== '') update_field('field_pickl_venue_order_url', $v['order'], $id);
    if ($v['lat'] !== '') { update_field('field_pickl_loc_lat', $v['lat'], $id); update_field('field_pickl_loc_lng', $v['lng'], $id); }
    update_post_meta($id, 'rank_math_title', $v['title']);
    update_post_meta($id, 'rank_math_description', $v['desc']);
    update_post_meta($id, 'rank_math_focus_keyword', $v['focus']);
    clean_post_cache($id);
    $chk = get_field('venue_sections', $id);
    echo "{$v['slug']} $id secs=" . count($chk ?: []) . " faqs=" . count(get_field('venue_faqs', $id) ?: []) . " lat=" . get_post_meta($id, 'map_lat', true) . " order=" . (get_field('venue_order_url', $id) ? 'Y' : 'N') . "\n";
}

// Hub term
if (!$existing) {
    $r = wp_insert_term($hub['name'], 'city', ['slug' => $hub['slug']]);
    if (is_wp_error($r)) { echo "TERM FAIL " . $r->get_error_message() . "\n"; return; }
    $tid = (int) $r['term_id'];
} else { $tid = (int) $existing->term_id; }
update_term_meta($tid, 'country_slug', 'eg');
$inc = [];
foreach ($hub['includes'] as $sl) { $t = get_term_by('slug', $sl, 'city'); if ($t) $inc[] = (string) $t->term_id; else echo "NO INCLUDE $sl\n"; }
$t = 'city_' . $tid;
update_field('field_pickl_city_includes', $inc, $t);
update_field('field_pickl_city_h1', $hub['h1'], $t);
update_field('field_pickl_city_hero_image', $hub['hero'], $t);
update_field('field_pickl_city_intro', $hub['intro'], $t);
update_field('field_pickl_city_map_heading', $hub['map_h'], $t);
update_field('field_pickl_city_map_body', $hub['map_b'], $t);
$secs = [];
foreach ($hub['sections'] as $s) {
    $items = [];
    foreach ($s['items'] as $it) $items[] = ['title' => $it['title'], 'image' => $img($it['image']), 'body' => $it['body']];
    $secs[] = ['heading' => $s['heading'], 'body' => $s['body'], 'image' => $img($s['image']), 'items' => $items];
}
update_field('field_pickl_city_sections', $secs, $t);
update_field('field_pickl_city_faqs', $hub['faqs'], $t);
update_term_meta($tid, 'rank_math_title', $hub['title']);
update_term_meta($tid, 'rank_math_description', $hub['desc']);
update_term_meta($tid, 'rank_math_focus_keyword', $hub['focus']);
echo "HUB $tid includes=" . implode(',', (array) get_field('city_includes', $t, false)) . " secs=" . count(get_field('city_sections', $t) ?: []) . " faqs=" . count(get_field('city_faqs', $t) ?: []) . "\n";
flush_rewrite_rules(false);
wp_cache_flush();
echo "DONE\n";
