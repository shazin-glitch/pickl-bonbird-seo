<?php
if (strpos(home_url(), 'pickl1dev') === false) { echo "NOT DEV\n"; return; }
$o = get_option('rank-math-options-titles'); $o['pt_page_default_rich_snippet'] = 'article'; update_option('rank-math-options-titles', $o);
if (function_exists('rocket_clean_domain')) rocket_clean_domain(); wp_cache_flush();
echo "page_default=" . get_option('rank-math-options-titles')['pt_page_default_rich_snippet'] . "\n";
