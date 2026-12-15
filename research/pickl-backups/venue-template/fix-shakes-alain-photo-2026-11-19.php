<?php
require_once ABSPATH . 'wp-admin/includes/media.php'; require_once ABSPATH . 'wp-admin/includes/file.php'; require_once ABSPATH . 'wp-admin/includes/image.php';
$G = 'Make It Gooder with Oreo or Lotus blended in, a chocolate, caramel or strawberry sauce, peanut butter or whipped cream.';
$fix = [
  3637 => ['Mirdif', 's', 'Shakes in vanilla, strawberry, chocolate or salted caramel, with Oreo or Lotus if you Make It Gooder.', 'Shakes come in vanilla, strawberry, chocolate or salted caramel. ' . $G],
  3569 => ['Mamsha', 's', 'Vanilla, strawberry, chocolate or salted caramel. Make It Gooder with Oreo or Lotus.', 'Shakes come in vanilla, strawberry, chocolate or salted caramel. ' . $G],
  3639 => ['jada', 's', 'vanilla, strawberry, chocolate or salted caramel. Make It Gooder with Oreo or Lotus.', 'vanilla, strawberry, chocolate or salted caramel. ' . $G],
  3638 => ['Al Ain', 'f', 'Yes. Vanilla, strawberry, chocolate or salted caramel, made Gooder with Oreo or Lotus.', 'Yes. Shakes come in vanilla, strawberry, chocolate or salted caramel. ' . $G],
];
$bk = [];
foreach ($fix as $id => $f) { if (get_post_type($id) !== 'location' || stripos(get_the_title($id), $f[0]) === false) { echo "WRONG POST $id\n"; return; } $bk[$id] = ['sections' => get_field('venue_sections', $id, false), 'faqs' => get_field('venue_faqs', $id)]; }
echo "BACKUP_JSON " . wp_json_encode($bk) . "\n";
// 1. import the Al Ain photo (dedupe on IG code)
$code = 'DdrDWM2jJSM';
$q = get_posts(['post_type' => 'attachment', 'post_status' => 'any', 'meta_key' => '_pickl_ig_code', 'meta_value' => $code, 'numberposts' => 1, 'fields' => 'ids']);
if ($q) { $new = $q[0]; } else {
  $tmp = wp_tempnam('ig'); copy(ABSPATH . 'wp-content/uploads/_ig_tmp_' . $code . '.jpg', $tmp);
  $new = media_handle_sideload(['name' => 'pickl-chicken-sando-heat-lettuce-pickles.jpg', 'tmp_name' => $tmp], 0, 'Pickl Chicken Sando with heat');
  if (is_wp_error($new)) { echo "SIDELOAD FAIL " . $new->get_error_message() . "\n"; return; }
  update_post_meta($new, '_pickl_ig_code', $code);
}
update_post_meta($new, '_wp_attachment_image_alt', 'Pickl Chicken Sando with heat, dill pickles, lettuce and comeback sauce');
echo "NEW_IMG $new\n";
// 2. text fixes
foreach ($fix as $id => $f) {
  if ($f[1] === 's') {
    $rows = $bk[$id]['sections']; $hits = 0;
    foreach ($rows as &$r) foreach ($r as $k => $v) if (is_string($v) && strpos($v, $f[2]) !== false) { $r[$k] = str_replace($f[2], $f[3], $v); $hits++; }
    unset($r);
    if ($hits !== 1) { echo "ABORT $id hits=$hits\n"; continue; }
    update_field('field_pickl_venue_sections', $rows, $id); echo "$id shake section fixed\n";
  } else {
    $faqs = array_map(function ($r) { return ['question' => $r['question'], 'answer' => $r['answer']]; }, $bk[$id]['faqs']); $hits = 0;
    foreach ($faqs as &$r) if ($r['answer'] === $f[2]) { $r['answer'] = $f[3]; $hits++; }
    unset($r);
    if ($hits !== 1) { echo "ABORT $id faq hits=$hits\n"; continue; }
    update_field('venue_faqs', $faqs, $id); echo "$id shake FAQ fixed\n";
  }
}
// 3. Al Ain photo swap 7517 -> new
wp_cache_flush();
$rows = get_field('venue_sections', 3638, false); $hits = 0;
foreach ($rows as &$r) foreach ($r as $k => $v) if ((string) $v === '7517') { $r[$k] = $new; $hits++; }
unset($r);
if ($hits !== 1) { echo "ABORT photo hits=$hits\n"; } else { update_field('field_pickl_venue_sections', $rows, 3638); echo "3638 photo 7517 -> $new\n"; }
wp_cache_flush();
