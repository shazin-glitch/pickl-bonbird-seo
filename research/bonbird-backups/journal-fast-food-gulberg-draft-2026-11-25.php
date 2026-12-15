<?php
// Bonbird LIVE site: creates a DRAFT journal post (not published). Shazin reviews + publishes.
$u = function ($path) { $id = attachment_url_to_postid(home_url('/wp-content/uploads/' . $path)); return $id; };
$feat = $u('2024/09/bonbird-pakistan-2.jpeg');
$bucket = $u('2023/04/18-pc-meal-bone-in.jpeg');
$wrap = $u('2023/04/GOOD-GOOD-CHICKEN-WRAP-copy.jpg');
$img = function ($id, $alt) { if (!$id) return ''; $s = wp_get_attachment_image_src($id, 'large'); return $s ? '<p><img src="' . esc_url($s[0]) . '" alt="' . esc_attr($alt) . '" width="' . $s[1] . '" height="' . $s[2] . '" /></p>' : ''; };
$exists = get_posts(['name' => 'fast-food-in-gulberg-lahore', 'post_type' => 'post', 'post_status' => 'any', 'numberposts' => 1]);
if ($exists) { echo "EXISTS {$exists[0]->ID}\n"; return; }
$c = '<h2>Fast food in Gulberg doesn\'t have to mean frozen.</h2>
<p>Gulberg has no shortage of fast food. Main Boulevard alone could feed you for a month. A lot of it, though, goes from a freezer straight into a fryer. Not ours. Every piece of chicken at <a href="/pk/lahore/cue-cinemas/">Bonbird Cue Cinemas</a> is fresh, never frozen, hormone free and antibiotic free, hand breaded and fried when you order. All bird, no bull.</p>
' . $img($feat, 'Bonbird fried chicken in Lahore') . '
<h2>Where to find us in Gulberg.</h2>
<p>Bonbird Cue Cinemas is on Main Boulevard, Gulberg. We\'re open 12pm to 11pm Monday to Thursday, and 12pm to midnight Friday to Sunday, so the late show is covered.</p>
<h2>What to order, depending on the night.</h2>
<p><strong>Before a film.</strong> The Bon Solo puts a Bon burger, a tender, fries and a drink in one order. Or go for the Chicken Melt: fresh fried chicken, triple cheese, cabbage and Good Good sauce.</p>
<p><strong>Feeding the family.</strong> Bone-in buckets come in 8, 12 or 18 pieces, with two flavours of your choice and family fries. Tender buckets too, if the kids want something easier to hold.</p>
' . $img($bucket, 'Bonbird 18 piece bone-in fried chicken bucket') . '
<p><strong>Lunch between meetings.</strong> A wrap: Classic, Good Good, BBQ, Korean or Buffalo, all made with fresh fried chicken tenders. Or a rice bowl, fresh fried chicken over turmeric rice.</p>
<p><strong>Just the chicken.</strong> Tenders or bone-in pieces on their own, no combo, no fuss.</p>
' . $img($wrap, 'Bonbird Good Good chicken wrap') . '
<h2>Pick your heat.</h2>
<p>Every piece gets a flavour. Plain Jane, Chicken Salt, Lemon Pepper or Jalapeno if you\'re keeping it calm. Medium Spice, Hot or XXX Hot if you\'re not. Then add Chicken Salt Fries, because you were always going to.</p>
<h2>Staying in?</h2>
<p><a href="/pk/order/">Order Bonbird</a> for delivery or pickup. The Messy Bowls are delivery only: chicken salt fries and fresh fried tenders, loaded with slaw and ranch or Mac &amp; Three Cheese.</p>
<h2>More Bonbird in Lahore.</h2>
<p>Not near Gulberg? Find us at <a href="/pk/lahore/dolmen-mall/">Dolmen Mall</a>, or order from <a href="/pk/lahore/johar-town/">Johar Town</a> for pickup and delivery. Every Lahore spot is on the <a href="/pk/lahore/">Lahore page</a>. See the full <a href="/pk/menu/">Pakistan menu</a>.</p>';
$id = wp_insert_post(['post_type' => 'post', 'post_status' => 'draft', 'post_title' => 'Fast Food in Gulberg, Done Fresh', 'post_name' => 'fast-food-in-gulberg-lahore', 'post_content' => $c], true);
if (is_wp_error($id)) { echo "FAIL " . $id->get_error_message() . "\n"; return; }
wp_set_post_terms($id, [34], 'category');
wp_set_post_terms($id, [45], 'market');
wp_set_post_terms($id, [48], 'content-type');
update_post_meta($id, '_wp_page_template', 'bonbird-blog-post-template.php');
update_post_meta($id, '_yoast_wpseo_primary_category', 34);
update_post_meta($id, '_yoast_wpseo_title', 'Fast Food in Gulberg, Lahore | Bonbird Cue Cinemas');
update_post_meta($id, '_yoast_wpseo_metadesc', 'Fast food in Gulberg that\'s fresh, never frozen. Bonbird at Cue Cinemas, Main Boulevard: buckets, tenders, burgers and wraps, open till midnight at weekends.');
update_post_meta($id, '_yoast_wpseo_focuskw', 'fast food in gulberg');
if ($feat) set_post_thumbnail($id, $feat);
echo "DRAFT $id status=" . get_post_status($id) . " feat=$feat bucket=$bucket wrap=$wrap preview=" . get_preview_post_link($id) . "\n";
