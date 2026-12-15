<?php
/**
 * Plugin Name: Pickl - App smart link (/getapp)
 * Description: eatpickl.com/getapp sends iPhone/iPad to the App Store, Android to Google Play, and everything else to /app/. Detection runs in the browser (JS), so the WP Engine page cache can safely cache one copy. Used as the Como gift "Success Redirect url" and for any campaign that needs one download link. Added 24 Nov 2026. Remove this file to remove the link.
 */
if (!defined('ABSPATH')) exit;

add_action('init', function () {
    if (empty($_SERVER['REQUEST_URI'])) return;
    $path = trim((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
    if ($path !== 'getapp') return;

    $ios     = 'https://apps.apple.com/app/id6759782831';
    $android = 'https://play.google.com/store/apps/details?id=de.smoothr.pickl';
    $other   = home_url('/app/');

    status_header(200);
    header('Content-Type: text/html; charset=utf-8');
    header('X-Robots-Tag: noindex, nofollow');
    ?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Get the Pickl app</title>
<style>
body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;background:#fff;color:#111;text-align:center;padding:16px;box-sizing:border-box}
h1{font-size:22px;margin:0 0 8px}
p{margin:0 0 20px;color:#555}
a.btn{display:block;margin:10px auto;max-width:260px;padding:14px 18px;border-radius:10px;background:#111;color:#fff;text-decoration:none;font-weight:600}
</style>
<script>
(function () {
  var ua = navigator.userAgent || '';
  var isIOS = /iPhone|iPad|iPod/i.test(ua) || (/Macintosh/i.test(ua) && navigator.maxTouchPoints > 1);
  var isAndroid = /Android/i.test(ua);
  var target = isIOS ? <?php echo wp_json_encode($ios); ?> : (isAndroid ? <?php echo wp_json_encode($android); ?> : <?php echo wp_json_encode($other); ?>);
  window.location.replace(target);
})();
</script>
</head>
<body>
<main>
<h1>Get the Pickl app</h1>
<p>Taking you to your app store...</p>
<a class="btn" href="<?php echo esc_url($ios); ?>">Download on the App Store</a>
<a class="btn" href="<?php echo esc_url($android); ?>">Get it on Google Play</a>
</main>
</body>
</html><?php
    exit;
}, 0);
