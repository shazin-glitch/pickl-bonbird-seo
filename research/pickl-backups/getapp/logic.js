(function () {
  var ua = navigator.userAgent || '';
  var isIOS = /iPhone|iPad|iPod/i.test(ua) || (/Macintosh/i.test(ua) && navigator.maxTouchPoints > 1);
  var isAndroid = /Android/i.test(ua);
  var target = isIOS ? "https:\/\/apps.apple.com\/app\/id6759782831" : (isAndroid ? "https:\/\/play.google.com\/store\/apps\/details?id=de.smoothr.pickl" : "https:\/\/pickl1dev.wpenginepowered.com\/app\/");
  window.location.replace(target);
})();
