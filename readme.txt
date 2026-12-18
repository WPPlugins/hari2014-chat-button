=== Hari2014 Chat Button ===
Contributors: hari2014
Tags: whatsapp, click to chat, qr code, contact button, business hours
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.1.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Contact button for WhatsApp chats: desktop visitors scan a QR code and continue on their phone. Stores no visitor data, sets no cookies.

== Description ==

This is a contact button, not a social sharing plugin. Visitors start a WhatsApp chat with you, the site owner.

**What makes it different**

* **From desktop to phone:** On a computer, visitors see a QR code that already contains your number and the prefilled message. They scan it and continue the chat on their phone. The code is generated in the browser, without any external service.
* **Nothing is loaded before a click:** No request to WhatsApp or anyone else on page load, no cookies, no tracking. Optionally the chat only starts after the visitor has ticked a consent box.
* **Business hours that work with page caching:** The opening state is calculated in the visitor's browser in your site's time zone, also for shifts across midnight. Outside of these hours you can show "currently not available" or hide the button.

**More features**

* Popup with greeting and prefilled message (placeholders {title}, {url}, {site}).
* Several team members with photo and role. Visitors choose whom to write to.
* Greeting bubble after some seconds, after scrolling or on exit intent.
* Colors, size, position, own icon, label next to the button, desktop/mobile display, hide on selected pages.
* Suggested text for your privacy policy.

Shortcode: `[hari2014_chat_button text="Ask via WhatsApp"]` shows a button inside your content that opens the chat popup.

The admin interface and the default texts are in German. All texts shown to visitors in the greeting, header and messages can be edited.

A separate Pro edition adds topic selection, callback requests, product questions for shops and cookie-free statistics. The free plugin is fully functional on its own.

WhatsApp is a trademark of WhatsApp LLC / Meta Platforms. This plugin is not affiliated with or endorsed by them.

== External services ==

This plugin links to the click-to-chat service of WhatsApp (wa.me). It is needed to open the chat.

* When: only when a visitor clicks to open the chat or scans the QR code. Nothing is sent when a page is loaded.
* What: the visitor is taken to wa.me with the phone number you configured and the prefilled message, which can contain the page title and page address. As with every website visit, the provider also receives the visitor's IP address and browser data.
* Provider: WhatsApp LLC / WhatsApp Ireland Limited (Meta Platforms). [Terms of service](https://www.whatsapp.com/legal/terms-of-service), [privacy policy](https://www.whatsapp.com/legal/privacy-policy).

== Privacy ==

The plugin does not store any visitor data and sets no cookies. The optional "show greeting only once" setting stores a flag in the sessionStorage of the current browser tab only.

== Third-party libraries ==

* QR Code Generator for JavaScript by Kazuhiko Arase (MIT license), https://github.com/kazuhikoarase/qrcode-generator, bundled in assets/js/qrcode.js, runs locally in the browser.

== Installation ==

1. Upload the plugin and activate it.
2. Go to "Chat-Button", tab "Ansprechpartner", and add at least one WhatsApp number (with country code, e.g. +49 ...).
3. Adjust texts, colors, business hours and greeting as you like.

== Frequently Asked Questions ==

= Does the plugin load anything from WhatsApp on page load? =
No. A connection is only made after a click or after scanning the QR code.

= Does it work with page caching? =
Yes. Business hours are calculated in the visitor's browser.

= What happens if the Pro edition is active as well? =
This plugin stays idle and shows a hint on the plugins screen. It never deactivates another plugin.

= What happens when I delete the plugin? =
All plugin settings are removed from the database, unless the Pro edition is still installed and uses them.

== Changelog ==

= 1.1.2 =
* The plugin no longer deactivates the Pro edition. If Pro is active, this plugin stays idle and shows a hint.
* Colors are validated again when the inline CSS is built.
* Invalid settings input is rejected cleanly.
* Readme: external service documented.

= 1.1.1 =
* Tested up to WordPress 7.2.

= 1.1.0 =
* First public release.
