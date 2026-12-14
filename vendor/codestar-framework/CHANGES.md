# Changes from Codestar Framework 2.3.1

This copy is based on Codestar Framework 2.3.1, Premium edition (https://codestarframework.com/), licensed GPLv2. bPlugins changed it in 2026 so it can ship in plugins hosted on WordPress.org. Every modified file carries a one-line notice that points here.

## Removed

- **Fields:** `map`, `typography`, `code_editor`, `icon`, `link`. The first four loaded Leaflet, webfontloader with Google Fonts, CodeMirror and Font Awesome from jsDelivr or Google. `link` included `wp-includes/class-wp-editor.php` directly. They are also gone from the `csf_fields` list.
- **Option classes:** Customizer, widget, nav menu, profile, taxonomy, comment and shortcode, plus `functions/customize.php`. Only admin options and metaboxes remain. The `CSF::create*()` methods for removed types are kept, so a host that calls one doesn't fatal; they do nothing.
- **Extras:** `samples/` and the whole `views/` folder: Codestar's own welcome page (it wrote an option from `$_GET` with no capability check or nonce) with its header, footer, support, release-notes, about, documentation, free-vs-premium and quickstart views and its two logo images. Also `functions/walker.php` (nav-menu option class) and `assets/js/gutenberg.js` (shortcode option class), whose classes are removed.
- **JavaScript:** the handlers for the removed fields (`code_editor` with its jsDelivr URLs, `icon`, `map`, `link`, `typography` with Google Fonts) and for the taxonomy, shortcode, widget and nav-menu frameworks, in `assets/js/main.js`.

## Remote assets

- Font Awesome 7.3.1 (Free) ships in `assets/fontawesome/` instead of loading from a CDN. Its icons are CC BY 4.0, its fonts SIL OFL 1.1 and its code MIT.
- Remote web fonts are not loaded.

## Security

- **Saving:** admin options save only for users with the page's `menu_capability`, and network storage also needs `manage_network_options`. Default values are written only for those users.
- **Metaboxes:** save only with `edit_post` on the post, only on the post types the metabox is registered for, never on revisions. The nonce action includes the metabox ID. Input is unslashed when read and slashed again for `update_post_meta()`.
- **Backup:** export, import and reset check the page's capability first and then a nonce bound to the page. They work only for options pages that show a backup field and store their data in the options table. Imported values go through each field's sanitize and validate, like a normal save, and unknown keys are dropped.
- **Ajax select (`csf-chosen`):** a request can no longer choose the function that runs or its arguments. The field signs its data source and query args (`csf_chosen_sign()`, HMAC with the site's nonce salt), and the handler checks the capability, the nonce and that signature before it runs anything. The search term is escaped with `preg_quote()`, and results are inserted as text, not HTML.
- **CSS output:** values of fields with `output` are cleaned before they become front-end CSS (`CSF_Abstract::sanitize_css_value()`): no rule breaks, no extra declarations, no remote `url()`.
- **Escaping:** output is escaped where it is printed. Markup goes through `wp_kses()` with `CSF::allowed_html()` (post HTML plus form controls), and saved values go through `esc_textarea()` or `esc_attr()`. The `wp_editor` field prints its script with `wp_print_inline_script_tag()`; JSON uses `wp_json_encode()`.
- **Robustness:** request values are type-checked before use, the section ID is an integer, and missing attachments no longer raise notices. `extract()` is gone.

## Loading

- The framework URL comes from `plugin_dir_url()` instead of the old theme and plugin path finder.
- The first copy that loads keeps its paths: `CSF_Setup::init()` returns early when the framework is already set up, so a later Codestar copy can't re-point it.
- Output CSS goes through `wp_add_inline_style()` on `wp_enqueue_scripts`, not `wp_head`.
- Assets load only on screens that show framework fields. `csf-plugins` declares its jQuery dependency.
- Translations load with `determine_locale()`, so the admin's profile language is used.

## Bundled libraries (`assets/js/plugins.js`)

| Library | Version | Licence |
|---|---|---|
| flatpickr | 4.6.13 (was 4.6.9) | MIT |
| Chosen (Harvest), customized by Codestar | 1.8.7 | MIT |
| Chosen Order | 1.2.1 | MIT |
| ajax-chosen, customized by Codestar (removed from the copy in this plugin; see the last section) | – | MIT |
| jQuery Interdependencies, customized by Codestar | – | MIT |
| jQuery serializeObject, customized by Codestar | 2.5.0 | BSD |
| Font Awesome Free (`assets/fontawesome/`) | 7.3.1 | CC BY 4.0, SIL OFL 1.1, MIT |

The Chosen, Chosen Order and Interdependencies licence lines were missing and are restored. `main.min.js` and `plugins.min.js` are rebuilt from their sources with terser.

## Not changed

- Text domain `csf` in bpl-codestar (the copy in this plugin uses the plugin's own text domain; see the last section). The class names `CSF` and `CSF_Setup` and the load guard `class_exists( 'CSF_Setup' )` are kept (only the first Codestar copy that loads runs; the bpl-codestar README explains what that means for plugins).
- `Version: 2.3.1` in `codestar-framework.php`. Plugins' wp.org checks read it for the readme's Third-Party Libraries entry.

## Changes in the copy shipped with Feeds for Pinterest (b-pinterest-feed)

This copy is bpl-codestar `v2.3.1-bpl.2` with four changes made in this plugin only:

- **Text domain:** every translatable string uses the plugin's text domain `b-pinterest-feed` instead of `csf` (73 places in 10 files: the gettext calls, `load_textdomain()` in `classes/setup.class.php`, and the `Text Domain` header of `codestar-framework.php`). The style and script handles `csf`, `csf-plugins` and the `csf_vars` object are names, not text domains, and are unchanged.
- **Translations:** the `languages/` folder (Codestar's own `csf` translations, last updated for 2.2.1) is removed. Its strings now use the plugin's text domain, so they are translated with the plugin on translate.wordpress.org; `load_textdomain()` finds no file and returns without loading anything.
- **Saving the options page:** `CSF_Options::set_options()` in `classes/admin-options.class.php` no longer takes the whole `$_POST`. A normal save reads only the four keys the form sends (the nonce, the option array, `csf_transient` and `csf_import_data`); an AJAX save reads only `data`. The nonce is unslashed and sanitized before `wp_verify_nonce()`, `csf_transient` is unslashed and sanitized, and the option array and transient must be arrays. Field values are still unslashed and sanitized field by field, as before. The capability check runs first, as in bpl-codestar.
- **ajax-chosen removed:** the ajax-chosen block (`CSFAjaxChosen`, "jQuery Chosen AJAX Autocomplete Library") is cut from `assets/js/plugins.js` and `assets/js/plugins.min.js`, because its upstream project says it is no longer maintained and this plugin has no AJAX select. In `assets/js/main.js` and `main.min.js` an AJAX Chosen select now becomes a plain Chosen select when `CSFAjaxChosen` is missing, so nothing throws. The rest of both files is unchanged.
