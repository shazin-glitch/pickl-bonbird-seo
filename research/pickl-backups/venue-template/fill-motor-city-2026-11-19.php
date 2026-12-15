<?php
$id = 3570;
if (get_post_type($id) !== 'location' || stripos(get_the_title($id), 'Motor City') === false) { echo "WRONG POST\n"; return; }
$A = (int) getenv('A'); $B = (int) getenv('B'); $C = (int) getenv('C');
foreach ([$A, $B, $C] as $a) if (get_post_type($a) !== 'attachment') { echo "MISSING IMG $a\n"; return; }
update_post_meta($A, '_wp_attachment_image_alt', 'Pickl triple smashed cheeseburger with pickles and secret sauce');
update_post_meta($B, '_wp_attachment_image_alt', 'Pickl spicy fried chicken sando with lettuce, pickles and comeback sauce');
update_post_meta($C, '_wp_attachment_image_alt', 'Pickl Messy Fries with beef bacon, dill pickles and secret sauce');
$keys = ['hero_heading','hero_description','address','venue_sections','getting_here_heading','getting_here_body','venue_faqs','rank_math_title','rank_math_description','rank_math_focus_keyword'];
$bk = []; foreach ($keys as $k) { $bk[$k] = strpos($k, 'rank_math') === 0 ? get_post_meta($id, $k, true) : get_field($k, $id, false); }
echo "BACKUP_JSON " . wp_json_encode($bk) . "\n";
update_field('hero_heading', 'Pickl Motor City', $id);
update_field('hero_description', "Award-winning smash burgers, any hour of the day or night. Most Motor City restaurants call last orders. Pickl Motor City is open 24 hours, so it never does.", $id);
update_field('address', 'Ribbon Mall, Motor City', $id);
update_field('field_pickl_venue_sections', [
  ['heading' => 'What you build is what you get.', 'image' => $A, 'image_focus' => 50, 'body' =>
    "<strong>Build Your Own</strong> comes single or double, or add a patty and make it a triple. <strong>Build Your Own Bacon</strong> is for anyone who already knows where this is going. There's a plant-based Build Your Own too.\n\nRather someone else did the designing? The Original, The Jeff and The BBQ Bacon Burger are the house builds: grain-fed beef, double chuck patty, potato bun, smashed on the grill."],
  ['heading' => 'Chicken sandos and tenders, at your heat.', 'image' => $B, 'body' =>
    "Fresh chicken breast, hand-breaded and fried when you order. <strong>The Chicken Sando</strong> keeps it to dill pickles, lettuce and comeback sauce, the <strong>Chicken Caesar Sando</strong> brings Caesar sauce and parmesan, and the <strong>Buffalo Chicken Sando</strong> goes buffalo and ranch. <strong>Tenders</strong> come in threes or sixes, with dill pickles and a dipping sauce.\n\nPick your heat for both: plain, medium-ish, feel the heat or Nashville. The reaper is there too, for dine-in only and after you sign a waiver."],
  ['heading' => 'Five hot dogs, and Messy Fries for the table.', 'image' => $C, 'body' =>
    "All beef: <strong>Chicago Dog</strong>, <strong>OG Dog</strong>, <strong>Spicy Dog</strong>, <strong>The Clown Dog</strong> and Build Your Own. The Clown Dog explains itself in person.\n\n<strong>Messy Fries</strong> pile on beef bacon, dill pickles and secret sauce. Technically for sharing. Nobody's checking.\n\nSauces, spice blends and pickles are made fresh daily. Everything else is on the <a href=\"/ae/menu/\">Pickl menu</a>."],
], $id);
update_field('field_pickl_venue_here_h', 'Ribbon Mall, any hour.', $id);
update_field('field_pickl_venue_here_b', "It's inside Ribbon Mall, which has its own parking, so if you're after restaurants in Motor City at 3am, you know where to go.\n\nCloser to JLT, <a href=\"/ae/dubai/jlt/\">Pickl JLT</a> keeps the same hours. All the Dubai spots are on <a href=\"/ae/dubai/\">the Dubai page</a>.", $id);
update_field('venue_faqs', [
  ['question' => 'What can I put on a Build Your Own at Pickl Motor City?', 'answer' => 'Lettuce, tomato, white onion, grilled mushrooms, jeff it up and the pickle range. Then any two sauces, mayo and aioli included.'],
  ['question' => "What's in The Clown Dog?", 'answer' => 'All-beef dog, cheese, secret sauce, diced dill, diced onion and lettuce in a potato bun. No actual clowns.'],
  ['question' => 'Does Pickl Motor City deliver?', 'answer' => 'Through Talabat, Careem, Noon Food, Deliveroo and Keeta. Designed by you, delivered to you.'],
], $id);
update_post_meta($id, 'rank_math_title', 'Burger Restaurant in Motor City, Open 24 Hours | Pickl');
update_post_meta($id, 'rank_math_description', "Time Out Dubai's Best Burger, 2022 and 2023. Ribbon Mall, Motor City, open 24 hours: build your own double cheeseburger, hot dogs and tenders.");
update_post_meta($id, 'rank_math_focus_keyword', 'motor city restaurants,restaurants in motor city,motor city dubai restaurants,ribbon mall motor city,pickl motor city');
wp_cache_flush();
$s = get_field('venue_sections', $id);
echo "sections=" . count($s ?: []) . " imgs=" . implode(',', array_map(function ($r) { return is_array($r['image']) ? $r['image']['ID'] : $r['image']; }, $s)) . " faqs=" . count(get_field('venue_faqs', $id) ?: []) . " addr=" . get_field('address', $id) . " url=" . get_permalink($id) . "\n";
