=== Feeds for Pinterest – Turn Your Boards into a Beautiful Gallery ===
Contributors: bplugins, shehabulislam
Donate link: https://www.buymeacoffee.com/abuhayat
Tags: pinterest, feed, pinterest feed, photo gallery, image gallery
Requires at least: 6.5
Tested up to: 7.2
Stable tag: 1.2.0
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Show the latest pins of a public Pinterest board as a grid, masonry, carousel or justified gallery, with a shortcode.

== Description ==

Feeds for Pinterest shows the latest pins of a public Pinterest board on your site. Create a feed, enter your Pinterest user name and the board, choose a layout, and paste the shortcode into a post, a page or a widget.

The pins are read from Pinterest by the visitor's browser when the page is shown. See **External services** below for what is sent, and when.

**[Live Demo](https://bblockswp.com/demo/b-pinterest-feed)**

= Quick start tutorial =
https://www.youtube.com/watch?v=XyPDxhMZ8CE

= Features =

- **Four layouts**: Grid, Masonry, Carousel and Justified.
- **Grid**: columns for desktop, tablet and mobile, row gap and column gap.
- **Masonry**: number of columns, row gap and column gap.
- **Carousel**: slides for desktop, tablet and mobile, space between slides, loop, mouse wheel, autoplay with its delay, and Slide, Fade, Flip or Cards effects.
- **Justified**: space between images, fade-in, and the alignment of the last row.
- **Image ratio** for the grid and the carousel: 16:9, 4:3, 1:1, 3:4 or 9:16.
- **Overlay** color on hover and **zoom** on hover.
- **Border** width for each side, style and color, and **border radius**.
- **Lightbox**: click a pin to see a larger image, with Previous and Next buttons and keyboard support. It can be turned off in Pinterest → Settings.
- Unlimited feeds, each with its own shortcode.
- Scripts and styles load only on pages that show a feed.

= My Social Feeds Pro =

[My Social Feeds Pro](https://bplugins.com/products/my-social-feeds/#pricing) is a separate plugin by bPlugins that shows feeds from several social networks. While its Pinterest feed is active, this plugin stands aside, and your existing feeds are shown by My Social Feeds Pro.

= Support =
If you find an issue or need help, please ask in the [support forum](https://wordpress.org/support/plugin/b-pinterest-feed/).

= Feedback =
If there is a feature you would like, please [let us know](mailto:support@bplugins.com "Send feedback").

== External services ==

This plugin shows pins from **Pinterest**, a service of Pinterest, Inc.

* **What it is used for**: to get the latest pins of the board you choose for a feed, and to show their images.
* **When**: each time a page with a feed is opened, and only on such pages. Nothing is sent when the plugin is activated, and nothing is sent from your server.
* **What is sent**: the visitor's browser requests `https://api.pinterest.com/v3/pidgets/boards/<user name>/<board>/pins/`, which contains the Pinterest user name and the board name you entered for the feed. The images are then loaded from `https://i.pinimg.com/`. Like any request a browser makes, these requests also give Pinterest the visitor's IP address, browser user agent and the address of your site.
* **Account**: no Pinterest account, key or login is needed. The board must be public.
* Pinterest [Terms of Service](https://policy.pinterest.com/en/terms-of-service), [Privacy Policy](https://policy.pinterest.com/en/privacy-policy) and [Developer Guidelines](https://policy.pinterest.com/en/developer-guidelines).

The Help page and the readme link to a tutorial video on YouTube. It is only a link: nothing is loaded from YouTube unless you open it.

== Source code and third-party libraries ==

All of this plugin's own JavaScript and CSS is shipped as readable source with no build step: `public/assets/js/feed.js`, `public/assets/js/justified.js`, `public/assets/css/style.css`, `admin/assets/js/admin.js` and `admin/assets/css/admin.css`.

The plugin's source code is also public on GitHub: [github.com/bPlugins/b-pinterest-feed](https://github.com/bPlugins/b-pinterest-feed). This release is tag [v1.2.0](https://github.com/bPlugins/b-pinterest-feed/tree/v1.2.0).

The plugin includes these libraries in `public/assets/vendor/`, unchanged except that the source-map comment was removed from `swiper-bundle.min.js` and the build marker comment from `justified-gallery.css`. Each folder also holds the library's license.

* **Swiper 14.5.0** (MIT) for the Carousel layout: `swiper/swiper-bundle.min.js` and `swiper/swiper-bundle.min.css`. Source: [github.com/nolimits4web/swiper, tag v14.5.0](https://github.com/nolimits4web/swiper/tree/v14.5.0). The files are the `swiper-bundle.min.*` files of the [swiper npm package](https://www.npmjs.com/package/swiper/v/14.5.0).
* **Justified Gallery 4.0.2** (MIT) for the Justified layout: `justified-gallery/justified-gallery.js` and `justified-gallery/justified-gallery.css`. Source: [github.com/miromannino/Justified-Gallery, tag 4.0.2](https://github.com/miromannino/Justified-Gallery/tree/4.0.2). The files are the `dist` files of the [justified-gallery npm package](https://www.npmjs.com/package/justified-gallery/v/4.0.2).
* **MiniMasonry 1.3.2** (MIT) for the Masonry layout: `minimasonry/minimasonry.min.js`. Source: [github.com/Spope/MiniMasonry.js, tag v1.3.2](https://github.com/Spope/MiniMasonry.js/tree/v1.3.2) (`src/minimasonry.js`). The file is `build/minimasonry.min.js` of the [minimasonry npm package](https://www.npmjs.com/package/minimasonry/v/1.3.2).

To rebuild a library file, run `npm pack <package>@<version>` and copy the file named above from the package.

= Codestar Framework 2.3.1 =

* **Used for:** the feed settings box and the Pinterest → Settings page, in the admin only.
* **Folder:** `vendor/codestar-framework/`
* **Source:** Premium edition from https://codestarframework.com/ (free edition: https://github.com/Codestar/codestar-framework), modified and maintained by bPlugins (build v2.3.1-bpl.2), which applies security and compatibility fixes to it. The unminified source ships in the folder, and `vendor/codestar-framework/CHANGES.md` lists every change from upstream.
* **License:** GPLv2 – https://github.com/Codestar/codestar-framework/blob/master/LICENSE.md
* **Changes in this copy:** Font Awesome 7.3.1 ships locally instead of loading from a CDN; remote web fonts are not loaded; handlers check capability and nonce; output is escaped where it is printed; assets load only on screens with its fields. Map, typography, code editor, icon and link fields, the welcome page and the Customizer, widget, menu, profile, taxonomy, comment and shortcode option classes are left out. Also left out in this plugin: accordion, background, backup, callback, checkbox, color_group, content, date, datetime, dimensions, fieldset, gallery, group, heading, image_select, link_color, media, notice, palette, radio, repeater, slider, sortable, sorter, spacing, subheading, submessage, tabbed, textarea, upload and wp_editor. In this plugin, its strings use the plugin's text domain `b-pinterest-feed` instead of `csf`, its options page reads only the form's own keys from `$_POST`, and the unmaintained ajax-chosen library is removed (see the end of `CHANGES.md`).
* **Bundled in it:** flatpickr 4.6.13, Chosen 1.8.7, Chosen Order 1.2.1, jQuery Interdependencies (all MIT), jQuery serializeObject 2.5.0 (BSD), Font Awesome Free 7.3.1 (CC BY 4.0, SIL OFL 1.1, MIT). Readable source: `vendor/codestar-framework/assets/js/plugins.js` (flatpickr, Chosen and the jQuery plugins, unminified); [Font Awesome 7.3.1](https://github.com/FortAwesome/Font-Awesome/tree/7.3.1), [flatpickr 4.6.13](https://github.com/flatpickr/flatpickr/tree/v4.6.13) and [Chosen 1.8.7](https://github.com/harvesthq/chosen/tree/v1.8.7) on GitHub.

== Installation ==

1. In your dashboard, go to Plugins → Add New, search for "Feeds for Pinterest", then install and activate it. Or upload the `b-pinterest-feed` folder to `/wp-content/plugins/` and activate it on the Plugins screen.
2. Go to Pinterest → Add Feed.
3. Enter your Pinterest user name and the board, as they appear in the board address: pinterest.com/username/board-name/.
4. Choose a layout and its options, then publish the feed.
5. Copy the shortcode, for example `[pinterest id="123"]`, into a post, a page or a Shortcode block.

== Frequently Asked Questions ==

= Where do I find the user name and the board? =

Open the board on pinterest.com. Its address looks like pinterest.com/username/board-name/. Enter the first part as the user name and the second part as the board.

= The feed says the board could not be loaded. =

Check the user name and the board, and make sure the board is public. Secret boards cannot be shown.

= Can I turn off the lightbox? =

Yes. Go to Pinterest → Settings and turn off "Open a larger image when a pin is clicked".

== Screenshots ==

1. Pinterest feed on the front end
2. Main menu
3. Feed settings
4. Shortcode column
5. Settings

== Changelog ==

= 1.2.0 - 14 December, 2026 =
* Update: Every feed option can now be changed: layout, columns, gaps, carousel options, image ratio, overlay, zoom and border.
* Update: Codestar Framework updated to the bPlugins build v2.3.1-bpl.2: nothing loads from other sites, every save checks the user's permission, and only the fields the plugin uses are included. Existing feeds and settings keep their values.
* Update: New built-in lightbox. It replaces Magnific Popup.
* Update: Swiper 14.5.0, Justified Gallery 4.0.2 and MiniMasonry 1.3.2. The plugin's own scripts are readable source.
* Update: Scripts and styles load only on pages with a feed and on the plugin's own admin screens. Front-end CSS classes now start with `bpfeed-`.
* Update: Activating the plugin no longer deactivates My Social Feeds and no longer opens the Help page. The Help page no longer embeds a video.
* Fix: Every feed option is checked before it is used on the page.
* Fix: The lightbox shows the large image again.
* Fix: Several feeds on one page each keep their own settings.

= 1.1.4 - 1 Dec, 2025 =
* condition added;

= 1.1.3 - 23 Nov, 2025 =
* MiniMasonry and justifiedGallery issues solved;

= 1.1.1 - 3 Oct, 2024 =
* Pro features moved to a separate plugin.

= 1.0 =
* First Release

== Upgrade Notice ==

= 1.2.0 =
Every feed option can now be changed, scripts load only where a feed is shown, and the libraries are up to date. If you styled a feed with your own CSS, update the selectors to the new `bpfeed-` classes.
