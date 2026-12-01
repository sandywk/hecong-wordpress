=== Hecong Live Chat ===
Contributors: aihecong
Tags: live chat, customer support, chat
Requires at least: 6.2
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 0.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Add Hecong live chat to a self-hosted WordPress site with a web channel ID.

== Description ==

Connect your site to Hecong so visitors can start conversations with your support team. A Hecong account and an active web channel are required.

The plugin uses the theme’s standard front-end footer. It supports ordinary WooCommerce shop, product and cart pages. Checkout, payment, order confirmation and account pages are excluded.

Check [Hecong support](https://aihecong.com/) for service availability in your region.

== Installation ==

1. Upload the plugin ZIP in Plugins > Add New Plugin > Upload Plugin and activate it.
2. In Hecong, open your web channel’s installation code and copy the value of `data-channel-id`.
3. Open Settings > Hecong Live Chat, enter the ID and save. Open a public page and check for the chat entry.

== Frequently Asked Questions ==

= How do I migrate from an existing embed? =

Remove the old Hecong installation code from WPCode, the theme or your tag manager. Then save the channel ID and clear full-page and CDN caches. If an optimizer rewrites or delays scripts, exclude the plugin loader and the Hecong SDK.

= What happens if I switch themes or stop using the plugin? =

The channel ID remains available after a theme switch or plugin deactivation. Clearing the ID or deactivating the plugin stops it from loading the SDK on newly generated pages. Clear any page cache afterward. Deleting the plugin removes its saved channel ID.

== External services ==

This plugin connects to [Hecong](https://aihecong.com/), an external live chat service that receives visitor conversations for your support team.

After an administrator saves a channel ID, visitors’ browsers request the SDK at `https://assets.aihecong.com/sdk/hecong.js` on supported pages. The SDK uses the configured channel ID to open the right chat entry. Hecong receives browser request, visit and device information to provide the widget. When visitors start a conversation, Hecong receives messages and any information they choose to share, so the support team can reply. An empty configuration does not connect to the service.

[Installation documentation](https://docs.aihecong.com/channels/web/install-code) | [Terms of Service](https://docs.aihecong.com/legal/service-agreement) | [Privacy Policy](https://aihecong.com/private)

== Changelog ==

= 0.1.0 =
* Add web channel configuration and load the Hecong chat entry on supported pages.
