<?php
if (strpos(home_url(), 'pickl1dev') === false) { echo "NOT DEV, abort\n"; return; }
$opt = get_option('rank-math-options-titles');
$map = [21 => 'soumaya-mahdi', 22 => 'kevin-cortes', 20 => 'malak-ibrahim', 15 => 'skybridge-solutions'];
$bk = ['pt_page_default_rich_snippet' => $opt['pt_page_default_rich_snippet'] ?? null, 'users' => []];
foreach ($map as $id => $slug) { $u = get_userdata($id); if (!$u) { echo "NO USER $id\n"; return; } $bk['users'][$id] = $u->user_nicename; if (get_user_by('slug', $slug)) { echo "SLUG TAKEN $slug\n"; return; } }
echo "BACKUP_JSON " . wp_json_encode($bk) . "\n";
$opt['pt_page_default_rich_snippet'] = 'off';
update_option('rank-math-options-titles', $opt);
foreach ($map as $id => $slug) { $r = wp_update_user(['ID' => $id, 'user_nicename' => $slug]); echo "user $id -> " . (is_wp_error($r) ? 'ERR ' . $r->get_error_message() : get_userdata($id)->user_nicename) . "\n"; }
if (function_exists('rocket_clean_domain')) rocket_clean_domain();
wp_cache_flush();
echo "page_default=" . get_option('rank-math-options-titles')['pt_page_default_rich_snippet'] . "\n";
