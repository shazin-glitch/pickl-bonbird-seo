<?php
$id = 3570;
if (get_post_type($id) !== 'location' || stripos(get_the_title($id), 'Motor City') === false) { echo "WRONG POST\n"; return; }
$A = 7498; $B = 7499; $C = 7500; $D = (int) getenv('D');
foreach ([$A, $B, $C, $D, 2848, 2824, 2854, 2832, 5777] as $a) if (get_post_type($a) !== 'attachment') { echo "MISSING IMG $a\n"; return; }
update_post_meta($D, '_wp_attachment_image_alt', 'Pickl OG Dog, Spicy Dog and The Clown Dog');
$bk = ['venue_sections' => get_field('venue_sections', $id, false), 'venue_faqs' => get_field('venue_faqs', $id, false)];
echo "BACKUP_JSON " . wp_json_encode($bk) . "\n";
$sig = '/ae/menu/#ssm-category-6656';
update_field('field_pickl_venue_sections', [
  ['heading' => 'What you build is what you get.', 'image' => $A, 'image_focus' => 50, 'body' =>
    "Go bespoke with <strong>Build Your Own</strong>: single or double, or add a patty and make it a triple. There's a bacon version and a plant-based one too.\n\nRather choose between our signature burgers? There are five: <strong>The Original</strong>, <strong>The New Yorker</strong>, <strong>The Jeff</strong>, <strong>The BBQ Bacon Burger</strong> and <strong>The Buffalo</strong>. Every beef burger is a grain-fed chuck patty, smashed on the grill and served on a potato bun.",
   'items' => [
     ['title' => 'The Original', 'image' => 2848, 'link' => $sig],
     ['title' => 'The New Yorker', 'image' => 2824, 'link' => $sig],
     ['title' => 'The Jeff', 'image' => 2854, 'link' => $sig],
     ['title' => 'BBQ Bacon', 'image' => 2832, 'link' => $sig],
     ['title' => 'The Buffalo', 'image' => 5777, 'link' => $sig],
   ]],
  ['heading' => 'Chicken sandos and tenders.', 'image' => $B, 'body' =>
    "Fresh chicken breast, hand-breaded and fried to order. <strong>The Chicken Sando</strong> is the classic, with dill pickles, lettuce and comeback sauce. The <strong>Chicken Caesar Sando</strong> adds Caesar sauce and parmesan, and the <strong>Buffalo Chicken Sando</strong> is tossed in buffalo sauce with ranch. <strong>Tenders</strong> come in threes or sixes, with dill pickles and a dipping sauce.\n\nPick your heat for the sandos and tenders:\n<ol class=\"v-heat\"><li>plain</li><li>medium-ish</li><li>feel the heat</li><li>Nashville</li><li>the reaper<small>dine-in only, signed waiver</small></li></ol>"],
  ['heading' => 'Pickl Motor City does hot dogs too. Five of them.', 'image' => $D, 'image_focus' => 100, 'body' =>
    "All beef, all on a potato bun. The <strong>Chicago Dog</strong> comes loaded with ketchup, mustard, diced dill, diced onion, tomato and fried onion. The <strong>OG Dog</strong> keeps it to ketchup, mustard, dill and onion. The <strong>Spicy Dog</strong> brings ranch, buffalo, jalapeno and feel the heat spice, and <strong>The Clown Dog</strong> goes cheese, secret sauce, dill, onion and lettuce. Or build your own."],
  ['heading' => 'Messy Fries, and a shake to finish.', 'image' => $C, 'body' =>
    "<strong>Messy Fries</strong> come piled with beef bacon, dill pickles and secret sauce. <strong>Sando Fries</strong> swap the bacon for fresh fried chicken and comeback sauce, and <strong>Spicy Fries</strong> get a hit of feel the heat spice. Technically for sharing. Nobody's checking.\n\nThen a shake, a sundae or a Coke Float. Sauces, spice blends and pickles are made fresh every day, and the rest is on the <a href=\"/ae/menu/\">Pickl menu</a>."],
], $id);
update_field('venue_faqs', [
  ['question' => 'What can I put on a Build Your Own at Pickl Motor City?', 'answer' => 'Lettuce, tomato, white onion, grilled mushrooms, jeff it up and the pickle range. Then any two sauces, mayo and aioli included.'],
  ['question' => "Is there a kids' menu at Pickl Motor City?", 'answer' => 'Yes. Little Pickl meals come with a cheeseburger, chicken sando, chicken tenders or a plant-based burger, plus fries or carrot sticks and a drink.'],
  ['question' => 'Can I have a burger without the bun?', 'answer' => 'Yes. Any of our burgers, beef or plant-based, can be made a lettuce wrap.'],
  ['question' => 'Can I get the reaper delivered?', 'answer' => "No. The reaper is dine-in only, and you sign a waiver first."],
  ['question' => 'Does Pickl Motor City deliver?', 'answer' => 'Yes, through Talabat, Careem, Noon Food, Deliveroo and Keeta.'],
], $id);
wp_cache_flush();
foreach (get_field('venue_sections', $id) as $s) echo $s['heading'].' | img='.(is_array($s['image'])?$s['image']['ID']:$s['image']).' | focus='.$s['image_focus'].' | items='.count($s['items'] ?: [])."\n";
echo "faqs=" . count(get_field('venue_faqs', $id) ?: []) . "\n";
