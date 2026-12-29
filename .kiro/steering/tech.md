# Tech

- **Language**: procedural PHP (Nuked-Klan 1.7 era, no classes/namespaces/autoload). A PHP 8 port by amir0ff (github.com/amir0ff/nuked-klan-php8) is the reference for modernization.
- **DB**: MySQL, accessed with legacy `mysql_*` calls through `connect()` in `nuked.php`. Tables use the prefix configured in `conf.inc.php`.
- **Frontend**: server-rendered HTML built by string concatenation, theme in `themes/`, CSS in `css/`, JS in `js/`.
- **Bundled libs**: `Includes/html2fpdf`, `Includes/nkCaptcha.php`, `Includes/nkSessions.php`.
- **No build system, package manager, linter or test suite.** Deploy by copying files to a PHP/Apache host (`.htaccess` is used).
- Run locally: `php -S localhost:8000` in the repo root (needs a MySQL DB and a `conf.inc.php`). Syntax check: `php -l <file>`.

## Conventions
- Every module file starts with the GPL header, then `if (!defined("INDEX_CHECK")) die(...)`. Keep this guard in new files.
- Modules load language strings with `translate("modules/<Mod>/lang/" . $language . ".lang.php")`. Add every new string to **both** `french.lang.php` and `english.lang.php` as `define("_NAME", "...")`.
- Access control: `nivo_mod($ModName)` (module level), `admin_mod($ModName)` (admin level), `$user[1]` (user level). Check these before admin actions.
- Routing: `index.php?file=<Module>&page=<page>&op=<op>`. Use `&amp;` in HTML links.
- Admin actions dispatch on `$_REQUEST['op']` via a `switch`.
- Escape input before SQL and output (existing code uses `mysql_real_escape_string`/`htmlspecialchars`). Do not introduce raw `$_GET`/`$_POST` in queries.
- **Encoding**: many files are ISO-8859-1, some with CRLF line endings. Preserve each file's encoding and line endings. Do not re-save as UTF-8 and do not reformat whole files.

## Git rules
- Never commit `conf.inc.php` (DB credentials, site hash). `conf.inc.php.example` is the template.
- Never commit `upload/` content, except `index.html` files (anti-listing) and the `.gif` icons at the `upload/` root.
- Keep `sql/*.sql` versioned (install/update scripts). DB backups (`*.bak`, `*.sql.gz`, `Backup/`) are ignored.
- `.history/` is editor history, ignore it.
