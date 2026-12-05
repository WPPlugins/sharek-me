=== ShareWave ===
Contributors: mokhtarbsaid
Tags: share, social media, sharing buttons, social share, share posts
Requires at least: 5.8
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 2.2.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Lightweight social sharing buttons for WordPress. Beautiful, fast, and fully customizable - no external scripts, no trackers.

== Description ==

ShareWave adds elegant social sharing buttons to your WordPress posts and pages. Built with performance in mind, it uses pure SVG icons instead of heavy icon libraries, keeping your site fast and clean.

**Supported platforms:**
Facebook, Twitter (X), LinkedIn, Pinterest, WhatsApp, Telegram, Reddit, Facebook Messenger, Viber, Flipboard, Email, Copy Link

**Why ShareWave?**

* **Lightweight** - Pure SVG icons with no external font libraries. Under 170KB total.
* **Flexible placement** - After content, floating left, floating right, or mobile bottom bar.
* **Full customization** - Choose button shape (round, rounded, square), colors, spacing, and animation effects.
* **Drag & drop ordering** - Arrange platforms in any order from the Advanced Settings panel.
* **Custom colors** - Use your brand color to override individual platform colors.
* **Shortcode support** - Place buttons anywhere using `[sharewave]` (or the legacy `[sharek_me]`).
* **Privacy friendly** - No data collection, no external requests. Sharing links are generated locally by WordPress.
* **RTL ready** - Full support for Arabic and other right-to-left languages.
* **Post type control** - Enable sharing on posts, pages, or any custom post type.
* **10 built-in animations** - Make your buttons stand out with Pulse, Shake, Bounce, Swing, Wobble, Flip, Zoom, Heartbeat, or Fade In/Out animations — or keep them static with No Animation.

= Translations =
* English
* Arabic

== Installation ==

1. Upload the `sharek-me` folder to the `/wp-content/plugins/` directory.
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. Navigate to **ShareWave** in the admin menu to configure settings.

== External Services ==

ShareWave constructs sharing URLs that redirect users to third-party social platforms. The plugin does not collect, store, or transmit any user data. No direct connection is made to external services - sharing only happens when a user manually clicks a button.

**Services used:**

- **Facebook** - [Privacy Policy](https://www.facebook.com/policy.php)
- **X (Twitter)** - [Privacy Policy](https://twitter.com/en/privacy)
- **Pinterest** - [Privacy Policy](https://policy.pinterest.com/en/privacy-policy)
- **LinkedIn** - [Privacy Policy](https://www.linkedin.com/legal/privacy-policy)
- **WhatsApp** - [Privacy Policy](https://www.whatsapp.com/legal/privacy-policy)
- **Telegram** - [Privacy Policy](https://telegram.org/privacy)
- **Reddit** - [Privacy Policy](https://www.redditinc.com/policies/privacy-policy)
- **Facebook Messenger** - [Privacy Policy](https://www.facebook.com/policy.php)
- **Viber** - [Privacy Policy](https://www.viber.com/terms/viber-privacy-policy/)
- **Flipboard** - [Privacy Policy](https://about.flipboard.com/privacy/)

== Frequently Asked Questions ==

= What is ShareWave? =
ShareWave is a WordPress plugin that adds fast, customizable social media sharing buttons to your posts and pages.

= Which social platforms are supported? =
Facebook, Twitter (X), LinkedIn, Pinterest, WhatsApp, Telegram, Reddit, Facebook Messenger, Viber, Flipboard, Email, and Copy Link.

= Does ShareWave slow down my site? =
No. ShareWave uses lightweight SVG icons with no external font libraries or tracking scripts. It is one of the most performance-friendly sharing plugins available.

= Can I customize the button design? =
Yes. You can control button shape, color, spacing, animation, placement, and platform order.

= Can I use my brand color for the buttons? =
Yes. The Style Settings panel includes a custom color option that overrides all platform colors with a single brand color.

= How do I place buttons inside a specific area? =
Enable the shortcode option in General Settings and use `[sharewave]` anywhere on your site.

= Does it work with any WordPress theme? =
Yes, ShareWave works with any theme and supports RTL layouts.

= Is it free? =
Yes, ShareWave is completely free with all features included.

= Support & Bug Reports =
For support or to report an issue, you can reach me through the [contact page](https://mokhtarbensaid.com/contact/) or create a topic in the [support forum](https://wordpress.org/support/plugin/sharek-me/).

== Screenshots ==

1. General settings - enable or disable platforms.
2. Style settings - button shapes and color options.
3. Style settings - placement and animation options.
4. Advanced settings - drag and drop platform ordering.
5. How to display the buttons in the interface.

== Changelog ==
= 2.2.1 =
* Restore legacy Sharek Me settings without replacing existing ShareWave settings.
* Render [sharewave] and the legacy [sharek_me] shortcode in place. Each group has its own keyboard-accessible expansion and copy-link buttons.
* Share the current page instead of the first post in floating mode, and restore Viber sharing links.

= 1.0.0 =
* Initial release.

= 1.2.0 =
* Technical fixes.

= 2.1.0 =
* Minor fixes and improvements.

= 2.0.0 =
* Added Copy Link sharing button.
* Implemented mobile bottom bar view.
* Added drag-and-drop platform ordering.
* Introduced `[sharewave]` shortcode support.
* Added dedicated Instructions page.
* Applied various technical improvements.

= 2.2.0 =
* Rebranded from "Sharek Me" to "ShareWave" for a fresher identity. The plugin slug remains unchanged (sharek-me) to preserve existing installations.
* Replaced FontAwesome with pure SVG icons - major performance improvement (plugin size reduced from 2.1MB to 168KB).
* Updated admin panel colors to match ShareWave brand identity.
* Improved admin UI consistency across General, Style, and Advanced settings.
* Fixed sharing buttons not displaying on archive pages, blog page, and shop page when using Floating Right or Floating Left placement.
* Fixed custom color CSS output (removed incorrect esc_html on inline styles).
* Fixed CodeMirror loading on non-plugin admin pages.
* Fixed review notice link pointing to wrong plugin slug.
* Updated tested up to WordPress 7.0.

== Upgrade Notice ==
= 2.2.1 =
Restores old Sharek Me shortcodes and settings, and fixes shortcode placement, sharing links, and button accessibility.


= 2.2.0 =
Major update: FontAwesome replaced with SVG icons. Plugin size reduced by 92%. Recommended for all users.