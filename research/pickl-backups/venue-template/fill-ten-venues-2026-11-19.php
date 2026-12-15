<?php
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/image.php';
$dir = getenv('BDIR');
$spec = json_decode(file_get_contents("$dir/spec.json"), true);
$ALT = $spec['alt'];
$img = function ($v) use ($dir, $ALT) {
    if (is_int($v) || ctype_digit((string) $v)) return (int) $v;
    if (!$v) return '';
    $code = substr($v, 3);
    $q = get_posts(['post_type' => 'attachment', 'post_status' => 'any', 'meta_key' => '_pickl_ig_code', 'meta_value' => $code, 'numberposts' => 1, 'fields' => 'ids']);
    if ($q) return (int) $q[0];
    $src = "$dir/ig-$code.jpg"; if (!file_exists($src)) { echo "NOFILE $code\n"; return ''; }
    $tmp = wp_tempnam("ig-$code.jpg"); copy($src, $tmp);
    $name = 'pickl-' . sanitize_title($ALT[$code] ?? $code) . '.jpg';
    $id = media_handle_sideload(['name' => $name, 'tmp_name' => $tmp], 0, $ALT[$code] ?? $code);
    if (is_wp_error($id)) { echo "SIDELOAD FAIL $code " . $id->get_error_message() . "\n"; return ''; }
    update_post_meta($id, '_pickl_ig_code', $code);
    update_post_meta($id, '_wp_attachment_image_alt', $ALT[$code] ?? '');
    return (int) $id;
};
$sig = '/ae/menu/#ssm-category-6656';
$SIG = [['title'=>'The Original','image'=>2848,'link'=>$sig],['title'=>'The New Yorker','image'=>2824,'link'=>$sig],['title'=>'The Jeff','image'=>2854,'link'=>$sig],['title'=>'BBQ Bacon','image'=>2832,'link'=>$sig],['title'=>'The Buffalo','image'=>5777,'link'=>$sig]];
$backup = [];
foreach ($spec['venues'] as $v) {
    $id = (int) $v['id'];
    if (get_post_type($id) !== 'location' || stripos(get_the_title($id), $v['check']) === false) { echo "WRONG POST {$v['slug']} $id\n"; continue; }
    $bk = ['_thumb' => get_post_thumbnail_id($id)];
    foreach (['hero_heading','hero_description','address','venue_sections','getting_here_heading','getting_here_body','venue_faqs'] as $k) $bk[$k] = get_field($k, $id, false);
    foreach (['rank_math_title','rank_math_description','rank_math_focus_keyword'] as $k) $bk[$k] = get_post_meta($id, $k, true);
    $backup[$v['slug']] = ['id' => $id, 'fields' => $bk];
    $rows = [];
    foreach ($v['sections'] as $s) {
        $r = ['heading' => $s['heading'], 'body' => $s['body'], 'image' => $img($s['image']), 'image_focus' => '', 'items' => []];
        if (($s['items'] ?? '') === 'SIG') $r['items'] = $SIG;
        $rows[] = $r;
    }
    update_field('hero_heading', $v['hero_h'], $id);
    update_field('hero_description', $v['hero'], $id);
    update_field('address', $v['address'], $id);
    update_field('field_pickl_venue_sections', $rows, $id);
    update_field('field_pickl_venue_here_h', $v['gh'], $id);
    update_field('field_pickl_venue_here_b', $v['gb'], $id);
    update_field('venue_faqs', $v['faqs'], $id);
    update_post_meta($id, 'rank_math_title', $v['title']);
    update_post_meta($id, 'rank_math_description', $v['desc']);
    update_post_meta($id, 'rank_math_focus_keyword', $v['focus']);
    $th = '';
    if (!empty($v['thumb'])) { $cur = get_post_thumbnail_id($id); if (!$cur) { set_post_thumbnail($id, (int) $v['thumb']); $th = ' thumb-set'; } else { $th = " thumb-kept($cur)"; } }
    clean_post_cache($id);
    $chk = get_field('venue_sections', $id);
    echo "{$v['slug']} $id secs=" . count($chk ?: []) . " imgs=" . implode(',', array_map(function ($x) { return is_array($x['image']) ? $x['image']['ID'] : $x['image']; }, $chk ?: [])) . " faqs=" . count(get_field('venue_faqs', $id) ?: []) . "$th\n";
}
file_put_contents("$dir/backup.json", wp_json_encode($backup, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES));
echo "BACKUP_BYTES " . filesize("$dir/backup.json") . "\n";
wp_cache_flush();
