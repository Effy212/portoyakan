// i18n enhancement hook. Server-side (?lang=) handles the actual switch.
// This script keeps client-side state in sync (e.g., for future SPA-like nav)
// and is safe to load on any page.
(function () {
  'use strict';
  var params = new URLSearchParams(window.location.search);
  var lang = params.get('lang');
  if (lang === 'id' || lang === 'en') {
    document.cookie = 'lang=' + lang + ';path=/;max-age=2592000;SameSite=Lax';
  }
})();
