=== CoreLink AI Receptionist ===
Contributors: tbconsult
Tags: ai receptionist, chatbot, appointment booking, lead capture, live chat
Requires at least: 6.3
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

An AI receptionist for your website: answers visitor questions, captures leads and books appointments, around the clock.

== Description ==

CoreLink AI Receptionist puts your business's AI receptionist on every page of your WordPress site. It answers questions about your services, hours and service area, takes callback and quote requests, and books appointments into your calendar, so a visitor who arrives at 11 PM still becomes a lead.

The plugin adds one script to your pages. Everything else, what the receptionist knows, your booking rules and your leads, is managed in your CoreLink AI dashboard.

You need a CoreLink AI account. Start a free trial at https://ai.usecorelink.com/

= Setup =

1. Install and activate the plugin.
2. Go to Settings > CoreLink AI.
3. Paste your business ID (or the whole embed code) from your CoreLink AI dashboard and save.

== External services ==

This plugin loads the CoreLink AI website widget from https://ai.usecorelink.com/widget.js on the public pages of your site. The widget is what visitors talk to.

When a visitor opens the widget and sends a message, books an appointment or leaves contact details, that message and those details are sent to CoreLink AI (ai.usecorelink.com), operated by Tech Blend Consulting LLC, to generate replies and deliver the lead to you. Loading the script also sends the visitor's IP address and browser details to that server, as any web request does. Nothing is sent from your WordPress admin or database.

* Terms of service: https://ai.usecorelink.com/terms
* Privacy policy: https://ai.usecorelink.com/privacy

== Frequently Asked Questions ==

= Does it slow down my site? =

The script loads asynchronously in the footer, after your page content.

= Where do I find my business ID? =

In your CoreLink AI dashboard, open the website assistant. The embed code there contains data-client="your-business-id".

= How do I remove it? =

Deactivate the plugin. Deleting it also removes its one saved setting.

== Changelog ==

= 1.0.0 =
* First release.
