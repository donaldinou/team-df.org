# Structure

```
index.php, nuked.php, globals.php   Entry point, core functions (connect, translate, nivo_mod, admin_mod, BBcode, get_blok...), request globals
conf.inc.php(.example)              DB config (untracked), see tech.md
intro.php, ban.php, captcha.php, opensearch.php, rss/   Misc entry points
Includes/                           Shared code: constants.php, version.php, nkCaptcha.php, nkSessions.php, html2fpdf/, blocks/ (sidebar/center blocks: block_*.php)
modules/<Name>/                     One folder per feature: index.php (public), admin.php (admin), blok.php (block), lang/, images/
lang/                               Global translations: french.lang.php, english.lang.php
themes/Na_BluSpace/                 Active theme
css/, js/, images/, extra/, help/   Static assets and help pages
sql/                                install.sql, update16_17.sql, module patches
upload/                             User uploads (untracked content)
changelog.txt, changelog_fr.txt     Release notes
```

## Module layout
A module `modules/Foo/` contains `index.php`, `admin.php`, optional `blok.php`, `lang/{french,english}.lang.php`, and `images/`. Every folder keeps an `index.html` stub to prevent directory listing: add one to any new folder.

Modules are reached as `index.php?file=Foo` (public) and `index.php?file=Foo&page=admin` (admin). New modules must register their SQL in `sql/` and their strings in both language files.
