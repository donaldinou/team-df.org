// Blocking, same-origin classic script (no inline code, CSP friendly): applies the
// saved theme and motion choice before first paint to avoid a flash, and marks the
// page as script-enabled (data-js) so the CSS reserves the room of the controls
// that a script reveals (see the data-reveal rules in src/styles/base.css).
// Keys must match src/lib/preferences.ts (checked by preferences.parity.test.ts).
(function () {
  var root = document.documentElement;
  root.dataset.js = '';
  try {
    var theme = localStorage.getItem('df-theme');
    var motion = localStorage.getItem('df-motion');
    if (theme === 'light' || theme === 'dark') root.dataset.theme = theme;
    if (motion === 'off') root.dataset.motion = 'off';
  } catch {
    // Storage blocked: keep the defaults (system theme, animations on).
  }
})();
