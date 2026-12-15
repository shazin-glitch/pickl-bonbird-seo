<?php
// DEV: first-section photo repeated the hero photo on 3 venues. Swap to matching food/kitchen shots.
$ig = function ($c) { $q = get_posts(['post_type'=>'attachment','post_status'=>'any','meta_key'=>'_pickl_ig_code','meta_value'=>$c,'numberposts'=>1,'fields'=>'ids']); return $q ? (int)$q[0] : 0; };
$fix = [3646 => $ig('DbAdgVojE9l'), 3645 => 1999, 7115 => $ig('Dbptpk8GsD0')];
foreach ($fix as $id => $img) {
  $rows = get_field('venue_sections', $id, false);
  $keys = array_keys($rows[0]);
  echo "$id before=" . json_encode($rows[0]['field_pickl_venue_sec_image'] ?? $rows[0][$keys[2]] ?? '?') . " keys=" . implode(',', $keys) . "\n";
  $rows[0]['field_pickl_venue_sec_image'] = $img; update_field('field_pickl_venue_sections', $rows, $id); clean_post_cache($id);
  $chk = get_field('venue_sections', $id);
  echo "$id after=" . (is_array($chk[0]['image']) ? $chk[0]['image']['ID'] : $chk[0]['image']) . " thumb=" . get_post_thumbnail_id($id) . "\n";
}
