<?php
// One JLT (post 420): October copy + approved edits (18 Nov 2026). Prints a JSON backup first.
$id = 420;
if (get_post_type($id) !== 'location' || stripos(get_the_title($id), 'JLT') === false) { echo "WRONG POST\n"; return; }
foreach ([1999, 2848] as $a) if (get_post_type($a) !== 'attachment') { echo "MISSING IMG $a\n"; return; }
$keys = ['hero_heading','hero_description','hero_eyebrow','address','venue_order_url','venue_sections','getting_here_heading','getting_here_body','venue_faqs','rank_math_title','rank_math_description','rank_math_focus_keyword'];
$bk = []; foreach ($keys as $k) { $bk[$k] = strpos($k, 'rank_math') === 0 ? get_post_meta($id, $k, true) : get_field($k, $id, false); }
echo "BACKUP_JSON " . wp_json_encode($bk) . "\n";

update_field('hero_heading', 'Pickl JLT', $id);
update_field('hero_description', "Ground floor, One JLT Tower, and no closing time. Among the restaurants in JLT, Pickl JLT is open 24 hours, every day, for the 7am meeting, the late shift and the cheeseburger that can't wait till morning.", $id);
update_field('address', 'Ground Floor, One JLT Tower, Jumeirah Lake Towers', $id);
update_field('field_pickl_venue_sections', [
  ['heading' => 'Smashed burgers at 3am, made to order.', 'image' => 1999, 'body' =>
    "The 3am menu is the 3pm menu, cooked the same way. Grain-fed beef, smashed on a hot grill. Chicken breast, breaded by hand, fried to order. Sauces and pickles made fresh that day."],
  ['heading' => 'First visit to Pickl JLT? Start with The Original cheeseburger.', 'image' => 2848, 'body' =>
    "Two chuck patties, cheese, dill pickles, white onion, mustard and ketchup in a potato bun. It's the burger we'd hand anyone who walks in unsure.\n\nThe Chicken Sando comes in five heat levels, from plain to the reaper. Start low. The reaper is dine-in only, waiver first, and never a 4am decision.\n\nBuild Your Own burgers, all-beef hot dogs, plant-based burgers, Messy Fries, tenders, shakes and Little Pickl meals are on too. <a href=\"/ae/menu/\">See the full menu</a>."],
], $id);
update_field('field_pickl_venue_here_h', 'Ground floor of One JLT, close to the metro.', $id);
update_field('field_pickl_venue_here_b', "One JLT is the DMCC tower on a corner plot in Jumeirah Lake Towers. Pickl takes the ground floor.\n\n<a href=\"/ae/dubai/jbr/\">Pickl JBR</a> is down on The Walk till 4am, and <a href=\"/ae/dubai/motor-city/\">Pickl Motor City</a> is open 24 hours too.", $id);
update_field('venue_faqs', [
  ['question' => "What's in The Chicken Sando at Pickl JLT?", 'answer' => 'Fresh fried chicken, dill pickles, lettuce and comeback sauce in a potato bun. Simple. Not Basic.'],
  ['question' => 'Can I skip the bun at Pickl JLT?', 'answer' => 'Yep. Ask for a lettuce wrap on any cheeseburger, plant-based included. All patty, zero bun.'],
  ['question' => 'Can I get Pickl JLT delivered?', 'answer' => 'Yes. Order it on Talabat, Careem, Noon Food, Deliveroo or Keeta.'],
], $id);
update_post_meta($id, 'rank_math_title', 'Pickl JLT | 24/7 Burger Restaurant, JLT Dubai');
update_post_meta($id, 'rank_math_description', "Time Out Dubai's Best Burger, 2022 and 2023. Ground floor of One JLT Tower, open 24 hours: smashed cheeseburgers, chicken sandos and shakes.");
update_post_meta($id, 'rank_math_focus_keyword', 'jlt restaurants,restaurants in jlt,best restaurants in jlt,restaurants near jlt,one jlt restaurants,pickl jlt');
wp_cache_flush();
$s = get_field('venue_sections', $id);
echo "sections=" . count($s ?: []) . " faqs=" . count(get_field('venue_faqs', $id) ?: []) . " h1=" . get_field('hero_heading', $id) . " addr=" . get_field('address', $id) . " here=" . get_field('getting_here_heading', $id) . " url=" . get_permalink($id) . "\n";
