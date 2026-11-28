=== EEAT Post Template ===
Contributors: hellosatya
Tags: eeat, author bio, schema, single post, faq
Requires at least: 6.5
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

A writer-friendly single post template that adds E-E-A-T signals: author byline, quick answer, disclosure, FAQ, author bio and schema.

== Description ==

EEAT Post Template gives your blog posts a clean, writer-friendly single post layout built around E-E-A-T: experience, expertise, authoritativeness and trust.

Readers and search engines see who wrote the post, why they can be trusted, and when it was last checked. Writers fill in a few simple fields; the template does the rest.

This first release is the plugin's foundation: the settings page, the plugin structure and the release tooling. The post template itself (author byline with credentials, published and updated dates, quick answer box, disclosure notice, FAQ, author bio box and Article, Person and FAQPage schema) follows in the next release.

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/`, or install the zip from Plugins → Add New → Upload.
2. Activate the plugin on the Plugins screen.
3. Go to Settings → EEAT Post Template.

== Frequently Asked Questions ==

= Does it replace my theme's single post template? =

That is what the plugin is for. You will be able to switch the template on or off in the settings, so your theme's own layout is always one click away.

= How do I change a template? =

Copy a file from the plugin's `templates/` folder to `wp-content/themes/<your-theme>/eeat-post-template/` and edit the copy.

= Is my data deleted when I delete the plugin? =

Only if "Delete data on uninstall" is ticked in the settings.

= Where is the source code of the block scripts? =

The JavaScript in `build/` is compiled. Its source is in the `blocks/` folder of the [GitHub repository](https://github.com/askhellosatya/eeat-post-template); `npm install && npm run build` compiles it again.

= Which third-party code does the plugin include? =

See `THIRD-PARTY-NOTICES.txt` in the plugin folder: it lists any bundled libraries with their licences.

== External services ==

This plugin does not connect to any external service.

== Changelog ==

= 1.0.0 =

* Initial release.

