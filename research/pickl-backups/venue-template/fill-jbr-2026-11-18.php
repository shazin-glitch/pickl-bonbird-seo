<?php
$id = 3567;
if (get_post_type($id) !== 'location' || stripos(get_the_title($id), 'JBR') === false) { echo "WRONG POST\n"; return; }
$A = (int) getenv('A'); $B = (int) getenv('B'); $C = (int) getenv('C');
foreach ([$A, $B, $C] as $a) if (get_post_type($a) !== 'attachment') { echo "MISSING IMG $a\n"; return; }
update_post_meta($A, '_wp_attachment_image_alt', 'Pickl smashed cheeseburger with fried onions');
update_post_meta($B, '_wp_attachment_image_alt', 'Pickl burgers, fries, chicken and a shake on a table');
update_post_meta($C, '_wp_attachment_image_alt', 'Pickl chicken tenders with dill pickles and dipping sauces');
$keys = ['hero_heading','hero_description','address','venue_sections','getting_here_heading','getting_here_body','venue_faqs','rank_math_title','rank_math_description','rank_math_focus_keyword'];
$bk = []; foreach ($keys as $k) { $bk[$k] = strpos($k, 'rank_math') === 0 ? get_post_meta($id, $k, true) : get_field($k, $id, false); }
echo "BACKUP_JSON " . wp_json_encode($bk) . "\n";
update_field('hero_heading', 'Pickl JBR', $id);
update_field('hero_description', "Beach till sunset, The Walk after dark, then Pickl JBR till 4am. It sits right across from the Hilton Jumeirah, with seating over two floors, and opens at 11am every day. Scrolling JBR restaurants for a burger? This is the one.", $id);
update_field('address', 'The Walk, JBR', $id);
update_field('field_pickl_venue_sections', [
  ['heading' => 'Award-winning burgers, just steps off JBR beach.', 'image' => $A, 'body' =>
    "JBR Walk restaurants aren't in short supply. The case for this one: grain-fed beef smashed on the grill, chicken breast hand-breaded and fried to order, and every sauce, spice blend and pickle made fresh each day."],
  ['heading' => 'A beach day at Pickl JBR, in four orders.', 'image' => $B, 'image_focus' => 60, 'body' =>
    "<ul>\n<li><strong>The New Yorker</strong> or <strong>The BBQ Bacon Burger</strong>, both on a double chuck patty and a potato bun. Or Build Your Own.</li>\n<li><strong>Spicy Fries</strong>, in case the sun wasn't hot enough.</li>\n<li>A <strong>Chicago Dog</strong>, all beef, built for eating on the move.</li>\n<li>A shake made Gooder with Oreo or Lotus, or a <strong>Coke Float</strong> for the nostalgic.</li>\n</ul>\nThe vegetarian in the group gets a plant-based burger, not a sad side salad. <a href=\"/ae/menu/\">The full menu lives here</a>."],
  ['heading' => 'The tenders nobody actually shares.', 'image' => $C, 'body' =>
    "Fresh chicken, breaded by hand and fried to order, with dill pickles and a dipping sauce on the side. Three for a snack, six for the table. The table rarely sees them."],
], $id);
update_field('field_pickl_venue_here_h', 'Two tram stops, two car parks, one Pickl.', $id);
update_field('field_pickl_venue_here_b', "The JBR 1 and JBR 2 tram stops drop you straight onto The Walk. Driving? Murjan Parking and The Beach Parking under Roxy Cinemas are both close, and there's valet along the promenade.\n\n<a href=\"/ae/dubai/jlt/\">Pickl JLT</a>, just inland in Jumeirah Lake Towers, is open 24 hours. The rest are on <a href=\"/ae/dubai/\">the Dubai page</a>.", $id);
update_field('venue_faqs', [
  ['question' => "What's in the Buffalo Chicken Sando at Pickl JBR?", 'answer' => 'Buffalo fried chicken, buffalo sauce, ranch, lettuce and parmesan in a potato bun.'],
  ['question' => 'Can I build my own hot dog at Pickl JBR?', 'answer' => 'Yep. All-beef dog, potato bun, then your sauce and toppings: diced jalapeno, fried onion, jeff it up and more. Extra cheese optional.'],
  ['question' => 'Does Pickl JBR deliver?', 'answer' => 'Talabat, Careem, Noon Food, Deliveroo, Keeta. Pick one.'],
], $id);
update_post_meta($id, 'rank_math_title', 'Pickl JBR | Burger Restaurant on The Walk, Open Till 4am');
update_post_meta($id, 'rank_math_description', "Time Out Dubai's Best Burger, 2022 and 2023. On The Walk, JBR, open 11am to 4am daily: smashed cheeseburgers, chicken sandos and shakes.");
update_post_meta($id, 'rank_math_focus_keyword', 'jbr restaurants,jbr beach restaurants,best restaurants in jbr,jbr walk restaurants,burger jbr,pickl jbr');
wp_cache_flush();
$s = get_field('venue_sections', $id);
echo "sections=" . count($s ?: []) . " imgs=" . implode(',', array_map(function ($r) { return is_array($r['image']) ? $r['image']['ID'] : $r['image']; }, $s)) . " faqs=" . count(get_field('venue_faqs', $id) ?: []) . " addr=" . get_field('address', $id) . " url=" . get_permalink($id) . "\n";
