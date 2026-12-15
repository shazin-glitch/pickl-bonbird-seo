<?php
// Pickl DEV: creates a DRAFT Arabic journal post (country eg). Needs a native Egyptian Arabic check before publishing.
$exists = get_posts(['name' => 'pickl-new-cairo', 'post_type' => 'post', 'post_status' => 'any', 'numberposts' => 1]);
if ($exists) { echo "EXISTS {$exists[0]->ID}\n"; return; }
$c = '<div dir="rtl" lang="ar">
<p>لو بتدوّر على مطاعم التجمع الخامس تستاهل المشوار، بيكل وصل. البرجر اللي اختارته تايم آوت دبي أفضل برجر في دبي سنة 2022 و2023 بقى عندك في القاهرة الجديدة.</p>
<h2>من دبي للتجمع الخامس.</h2>
<p>بيكل بدأ في دبي سنة 2019، ووصل مصر صيف 2024 في الساحل الشمالي. بعدها بشهور فتح <a href="/eg/sheikh-zayed-giza/park-street-west/">بارك ستريت ويست</a> في الشيخ زايد، أول بيكل في القاهرة. ودلوقتي في التجمع الخامس فرعين.</p>
<h2>بيكل بارك ستريت إيست.</h2>
<p><a href="/eg/greater-cairo/park-st-east/">بيكل بارك ستريت إيست</a> جوه ذا درايف، مفتوح من 11 الصبح لحد 2 بالليل كل يوم. غدا شغل، عشا مع العيلة، أو برجر الساعة واحدة بالليل.</p>
<h2>بيكل هايد بارك.</h2>
<p><a href="/eg/new-cairo/hyde-park/">بيكل هايد بارك</a> في هايد آوت، منطقة الأكل المفتوحة في هايد بارك. مفتوح من 12 الضهر لحد 12 بالليل.</p>
<h2>تطلب إيه؟</h2>
<p>ابدأ بـ The Original: طبقتين لحم بقري سماش على الجريل، جبنة، مخلل شبت، بصل أبيض، مستردة وكاتشب في عيش البطاطس. عايز حاجة فيها نار؟ The Jeff. بتحب الفراخ؟ The Chicken Sando بخمس درجات حرارة، من السادة لحد الريبر (الريبر للأكل في المطعم بس، وبعد توقيع إقرار).</p>
<p>وفيه برجر نباتي، ووجبات Little Pickl للأطفال، وشيكس فانيليا وفراولة وشوكولاتة. <a href="/eg/menu/">المنيو كامل هنا</a>.</p>
<h2>قريب منك برضه.</h2>
<p><a href="/eg/madinaty-greater-cairo/madinaty/">بيكل مدينتي</a> في ذا ستريب مول، مفتوح لحد 2 بالليل. وكل فروع القاهرة على صفحة <a href="/eg/cairo/">بيكل القاهرة</a>. والتوصيل متاح على طلبات.</p>
</div>';
$id = wp_insert_post(['post_type' => 'post', 'post_status' => 'draft', 'post_title' => 'بيكل في التجمع الخامس', 'post_name' => 'pickl-new-cairo', 'post_content' => $c], true);
if (is_wp_error($id)) { echo "FAIL " . $id->get_error_message() . "\n"; return; }
$cat = get_term_by('slug', 'launches', 'category'); if ($cat) wp_set_post_terms($id, [$cat->term_id], 'category');
$eg = get_term_by('slug', 'eg', 'country'); if ($eg) wp_set_post_terms($id, [$eg->term_id], 'country');
update_post_meta($id, 'rank_math_title', 'مطاعم التجمع الخامس: بيكل في القاهرة الجديدة | Pickl');
update_post_meta($id, 'rank_math_description', 'بيكل، أفضل برجر في دبي حسب تايم آوت دبي 2022 و2023، في التجمع الخامس: بارك ستريت إيست وهايد بارك. سماش برجر، ساندوتشات فراخ، وتوصيل على طلبات.');
update_post_meta($id, 'rank_math_focus_keyword', 'مطاعم التجمع الخامس,بيكل التجمع الخامس,pickl new cairo');
set_post_thumbnail($id, 4790);
echo "DRAFT $id " . get_post_status($id) . " country=" . implode(',', wp_get_post_terms($id, 'country', ['fields' => 'slugs'])) . " preview=" . get_preview_post_link($id) . "\n";
