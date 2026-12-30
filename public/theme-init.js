// Blocking, same-origin classic script (no inline code, CSP friendly): applies the
// saved theme and motion choice before first paint to avoid a flash.
// Keys must match src/lib/preferences.ts (checked by preferences.parity.test.ts).
(function () {
  try {
    var root = document.documentElement;
    var theme = localStorage.getItem('df-theme');
    var motion = localStorage.getItem('df-motion');
    if (theme === 'light' || theme === 'dark') root.dataset.theme = theme;
    if (motion === 'off') root.dataset.motion = 'off';
  } catch {
    // Storage blocked: keep the defaults (system theme, animations on).
  }
})();
