=== EEAT Post Template ===
Contributors: hellosatya
Tags: eeat, author bio, schema, single post, faq
Requires at least: 6.5
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.2.0
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

A writer-friendly single post template that adds E-E-A-T signals: author byline, quick answer, disclosure, FAQ, author bio and schema.

== Description ==

EEAT Post Template gives your blog posts a clean, writer-friendly layout built around E-E-A-T: experience, expertise, authoritativeness and trust.

Readers and search engines see who wrote the post, why they can be trusted, and when it was last checked. Writers fill in a few plain fields under the editor; the plugin does the rest.

= The layout =

A clean two-column single post template:

* **Header:** categories, title, a short summary (the post's own summary, or its excerpt), then the author with job title, published and updated dates, and reading time. The featured image goes above or below the header, or is hidden (your choice in the settings).
* **Disclosure:** sponsorships, affiliate links or free products, per post or a default for the whole site.
* **Content**, then an **FAQ** with question and answer pairs and the **sources** you used.
* **Author box:** bio, credentials, expertise and social icons for the author's profiles (GitHub, LinkedIn, X, WordPress.org, YouTube and more).
* **Sidebar:** a sticky table of contents that highlights the section being read, share buttons (X, LinkedIn, Facebook, WhatsApp, email, copy link) and related posts from the same categories. On phones the table of contents folds into the top of the post and the rest moves below it.
* **Schema:** BlogPosting, Person (with job title, expertise and profile links), publisher, reviewer and FAQPage, as JSON-LD. Set to Automatic, it steps aside when Yoast SEO, Rank Math, All in One SEO, SEOPress or The SEO Framework already add schema.

Share buttons are plain links: no scripts or trackers from the networks load on your pages.

= Works with your theme =

Choose the placement under Settings → EEAT Post Template:

* **Replace the single post template** (default): the two-column layout. Classic themes use the plugin's template between your theme's header and footer; block themes get a "Single post with E-E-A-T" template you can edit in the Site Editor (WordPress 6.7 or later).
* **Inside the post content:** keeps your theme's layout and adds the parts before and after the text.
* **Only where I add the block:** place the E-E-A-T section block yourself, in a post or in a template.

Any post can go back to the theme's normal layout with one tick.

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/`, or install the zip from Plugins → Add New → Upload.
2. Activate the plugin on the Plugins screen.
3. Fill in your job title, credentials, expertise and profile links under Users → Profile.
4. Edit a post and fill in the "E-E-A-T details" box under the editor: a summary, a disclosure, FAQ, sources and who reviewed it.
5. Optional: choose the placement and your editorial policy page under Settings → EEAT Post Template.

== Frequently Asked Questions ==

= Does it replace my theme's single post template? =

Yes, by default. Choose "Inside the post content" in the settings to keep your theme's layout and add the parts to the post content instead, or untick the box on a single post.

= Where does the table of contents come from? =

From the headings in the post (H2, or H2 and H3, in the settings). Posts with fewer headings than the minimum you set get none.

= Will I get duplicate schema with my SEO plugin? =

No. With the default "Automatic" setting the plugin adds no schema when a known SEO plugin is active. Choose "Always" or "Never" to decide yourself.

= Where does the author's photo and bio come from? =

The photo is the WordPress avatar (Gravatar, or an avatar plugin). The bio is the Biographical Info field of the user's profile.

= Can I change how a part looks? =

Copy a file from the plugin's `templates/` folder to `wp-content/themes/<your-theme>/eeat-post-template/` (keeping the `parts/` folder) and edit the copy. The accent colour is in the settings.

= Can I use it on pages or custom post types? =

Yes, with the `eeat_pt_post_types` filter, for example `add_filter( 'eeat_pt_post_types', fn( $types ) => array( 'post', 'guide' ) );`.

= Is my data deleted when I delete the plugin? =

Only if "Delete data on uninstall" is ticked in the settings.

= Where is the source code of the block script? =

The JavaScript in `build/` is compiled. Its source is in the `blocks/` folder of the [GitHub repository](https://github.com/askhellosatya/eeat-post-template); `npm install && npm run build` compiles it again.

= Which third-party code does the plugin include? =

See `THIRD-PARTY-NOTICES.txt` in the plugin folder: it lists any bundled libraries with their licences.

== External services ==

This plugin does not connect to any external service. Author photos use WordPress's own avatar function, which loads them from Gravatar unless your site uses another avatar source.

== Changelog ==

= 1.2.0 =

* Redesign the single post template: summary and author details under the title, featured image above or below, sticky table of contents, share buttons and related posts (#7)
* Show social icons for the author's profile links in the author box (#8)

= 1.1.0 =

* Add an E-E-A-T single post layout: author byline, quick answer, disclosure, FAQ, sources and author box (#3)
* Add Article, Person and FAQPage schema to posts (#4)

= 1.0.0 =

* Initial release.

