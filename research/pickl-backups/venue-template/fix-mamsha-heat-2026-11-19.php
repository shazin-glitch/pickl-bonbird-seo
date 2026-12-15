<?php
$id = 3569;
if (get_post_type($id) !== 'location' || stripos(get_the_title($id), 'Mamsha') === false) { echo "WRONG POST\n"; return; }
$old = '<strong>Tenders</strong> come in threes or sixes. Pick your heat for the sandos and tenders:';
$new = '<strong>Tenders</strong> come small or large, and <strong>The Chicken Sando</strong> comes with dill pickles, lettuce and comeback sauce. Pick your heat for both:';
$rows = get_field('venue_sections', $id, false);
echo "BACKUP_JSON " . wp_json_encode($rows) . "\n";
$hits = 0;
foreach ($rows as &$r) foreach ($r as $k => $v) if (is_string($v) && strpos($v, $old) !== false) { $r[$k] = str_replace($old, $new, $v); $hits++; }
unset($r);
if ($hits !== 1) { echo "ABORT hits=$hits\n"; return; }
update_field('field_pickl_venue_sections', $rows, $id);
wp_cache_flush();
$after = get_field('venue_sections', $id, false);
echo "OK rows=" . count($after) . " changed=" . (strpos(wp_json_encode($after), 'Pick your heat for both') !== false ? 'yes' : 'NO') . "\n";
