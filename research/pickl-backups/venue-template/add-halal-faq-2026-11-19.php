<?php
$ids = [3570,3637,422,424,1382,3568,3569,3638,3639,3552,2072];
$q = 'Is Pickl halal?'; $a = 'Yes. Everything on the menu is halal, and the bacon is beef bacon.';
$bk = [];
foreach ($ids as $id) { if (get_post_type($id) !== 'location') { echo "WRONG POST $id\n"; return; } $bk[$id] = get_field('venue_faqs', $id); }
echo "BACKUP_JSON " . wp_json_encode($bk) . "\n";
foreach ($ids as $id) {
  $rows = array_map(function ($r) { return ['question' => $r['question'], 'answer' => $r['answer']]; }, $bk[$id] ?: []);
  $has = false; foreach ($rows as $r) if (stripos($r['question'], 'halal') !== false) $has = true;
  if ($has) { echo "$id skip (already has halal)\n"; continue; }
  $rows[] = ['question' => $q, 'answer' => $a];
  update_field('venue_faqs', $rows, $id);
}
wp_cache_flush();
foreach ($ids as $id) { $f = get_field('venue_faqs', $id); $l = end($f); echo basename(get_permalink($id)) . " $id faqs=" . count($f) . " last=" . $l['question'] . "\n"; }
