=== HS EEAT Single Post Template – Author Box, TOC & FAQ Schema ===
Contributors: hellosatya
Tags: author box, table of contents, faq schema, single post template, eeat
Requires at least: 6.5
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.3.4
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

A clean single post template that builds reader trust: author box with credentials, sticky table of contents, FAQ, sources and E-E-A-T schema.

== Description ==

**HS EEAT Single Post Template** turns every blog post into a clear, trustworthy article. It shows readers who wrote the post, why that person knows the topic, when it was last updated and where the facts come from. It also tells search engines the same thing with structured data.

You fill in a few plain fields. The plugin does the layout, the design and the schema. No page builder, no shortcodes, no coding.

= Why E-E-A-T matters =

E-E-A-T stands for **Experience, Expertise, Authoritativeness and Trust**. Google's search quality guidelines use it to judge whether content is helpful and reliable, especially for advice on money, health, technology and products. Readers look for the same signals: a real author, clear dates, honest disclosures and sources. This plugin puts all of them on every post, in the same place, every time.

= What your posts get =

**A clear header**

* Category, title and a one-line summary under the title (your own summary, or the post excerpt).
* The author's photo, name and job title, the published and updated dates, and the reading time.
* "Reviewed by" for posts an expert has checked, and a link to your editorial policy.
* The featured image above or below the header, or hidden.

**Trust built into the post**

* **Disclosure box** for sponsorships, affiliate links or free products, per post or a default for the whole site.
* **FAQ section** with question and answer pairs, added in the editor with one click.
* **Sources list** that links to the research and references you used.
* **Author box** with bio, credentials, areas of expertise and social icons for LinkedIn, GitHub, X, WordPress.org, YouTube, Instagram and more.

**A sidebar that keeps readers reading**

* **Sticky table of contents**, built from your headings. It stays in view while readers scroll and highlights the section they are reading.
* **Share buttons** for X, LinkedIn, Facebook, WhatsApp, email and copy link. They are plain links: no tracking scripts from social networks load on your pages.
* **Related posts** from the same category, with thumbnails.

On phones the layout becomes one column: the table of contents folds into an "On this page" menu at the top, and the share buttons and related posts move below the post.

**Schema for search engines**

The plugin adds JSON-LD structured data for **BlogPosting**, the author as a **Person** (job title, expertise and profile links), the **publisher**, the **reviewer** and **FAQPage**. If Yoast SEO, Rank Math, All in One SEO, SEOPress or The SEO Framework already adds schema, the plugin steps aside automatically, so you never get duplicate markup.

= Works with your theme =

* **Block themes** (like Twenty Twenty-Five) get a "Single post with E-E-A-T" template that you can also edit in the Site Editor (WordPress 6.7 or later).
* **Classic themes** (like Twenty Twenty-One) get the same layout between your theme's header and footer.
* Prefer your theme's own layout? Choose "Inside the post content" and the parts are added before and after the text instead.
* Want full control? Place the **E-E-A-T section** block yourself, in a post or a template.

Any single post can go back to the theme's normal layout with one tick.

= Made for writers =

* Everything is in one "E-E-A-T details" box under the editor. Leave a field empty and that part simply doesn't show.
* Author details are filled in once, in the user profile, and appear on every post.
* Light, fast and accessible: one small stylesheet and script, loaded only on posts, with keyboard-friendly links and proper headings.

== Installation ==

1. In your dashboard, go to **Plugins → Add New Plugin**, search for "HS EEAT Single Post Template" and click **Install Now**, then **Activate**. (Or upload the zip from Plugins → Add New Plugin → Upload Plugin.)
2. Go to **Users → Profile** and fill in your job title, credentials, expertise and profile links under "Author expertise (E-E-A-T)".
3. Edit any post and fill in the **E-E-A-T details** box under the editor: summary, disclosure, FAQ, sources and reviewer.

That's it. Open the post to see the new layout. To change what shows, go to **Settings → HS EEAT Single Post Template**.

== Frequently Asked Questions ==

= What is E-E-A-T and does this plugin help with SEO? =

E-E-A-T (Experience, Expertise, Authoritativeness, Trust) is how Google's quality guidelines describe trustworthy content. The plugin makes those signals visible on the page (author, credentials, dates, sources, disclosures) and adds matching schema. It can't guarantee rankings, but it helps readers and search engines see why your content can be trusted.

= How do I add an author box to my posts? =

Activate the plugin and fill in your profile under Users → Profile. The author box appears after every post with your photo, bio, job title, expertise and social icons.

= How do I add a table of contents? =

You don't need to do anything. The table of contents is built from the headings in each post (H2, or H2 and H3). Posts with fewer than two headings get none; you can change that number in the settings.

= Does it add FAQ schema? =

Yes. Add questions and answers in the E-E-A-T details box and the plugin adds FAQPage schema along with the visible FAQ section.

= Will I get duplicate schema with Yoast SEO or Rank Math? =

No. With the default "Automatic" setting the plugin adds no schema when a known SEO plugin is active. You can also choose "Always" or "Never".

= Does it replace my theme's single post template? =

Yes, by default. Choose "Inside the post content" in the settings to keep your theme's layout, or tick "Use the theme's normal layout for this post" on any single post.

= Does it work with block themes and classic themes? =

Yes, both. Block themes get an editable block template; classic themes get a PHP template between your theme's header and footer.

= Where do the author's photo and bio come from? =

The photo is your WordPress profile picture (Gravatar, or an avatar plugin). The bio is the Biographical Info field in your profile.

= Do the share buttons track my visitors? =

No. They are plain links to each network's share page. Nothing loads from social networks until a visitor clicks.

= Can I change how it looks? =

Pick an accent colour in the settings. For bigger changes, copy any file from the plugin's `templates/` folder to `wp-content/themes/your-theme/hs-eeat-single-post-template/` and edit the copy.

= Can I use it on pages or custom post types? =

Yes, with the `eeat_pt_post_types` filter, for example `add_filter( 'eeat_pt_post_types', fn( $types ) => array( 'post', 'guide' ) );`.

= I used the plugin when it was called "EEAT Post Template". What changes? =

Only the name and folder. Install and activate this version, then delete the old one: your settings, post details and author fields carry over.

= Is my data deleted when I delete the plugin? =

Only if you tick "Delete data on uninstall" in the settings.

= Where is the source code of the block script? =

The JavaScript in `build/` is compiled. Its source is in the `blocks/` folder of the [GitHub repository](https://github.com/askhellosatya/hs-eeat-single-post-template); `npm install && npm run build` compiles it again.

= Which third-party code does the plugin include? =

See `THIRD-PARTY-NOTICES.txt` in the plugin folder.

== External services ==

This plugin does not connect to any external service by itself.

* Author photos use WordPress's own avatar function, which loads them from Gravatar unless your site uses another avatar source.
* Share buttons are plain links to X, LinkedIn, Facebook, WhatsApp and email. No data is sent to these services unless a visitor clicks a button, which opens that service's share page with the post's title and link. See each service's terms and privacy policy: [X](https://x.com/en/privacy), [LinkedIn](https://www.linkedin.com/legal/privacy-policy), [Facebook](https://www.facebook.com/privacy/policy/), [WhatsApp](https://www.whatsapp.com/legal/privacy-policy).

== Screenshots ==

1. The single post template: title, summary, author details and featured image, with a sticky table of contents, share buttons and related posts.
2. FAQ, sources and the author box with credentials, expertise and social icons, beside the sticky sidebar.
3. On phones: one column, with the table of contents folded into the top of the post, then the author box and share buttons.
4. The E-E-A-T details box under the post editor: summary, disclosure and FAQ.
5. Author expertise fields in the user profile: job title, credentials, expertise and profile links.
6. The settings page.

== Changelog ==

= 1.3.4 =

* Fix a crash when the E-E-A-T section block showing the table of contents is placed inside a post (#20)

= 1.3.3 =

* Maintenance release.

= 1.3.2 =

* Maintenance release.

= 1.3.1 =

* Fix the sidebar's table of contents covering the related posts while scrolling (#12)

= 1.3.0 =

* Rename the plugin to HS EEAT Single Post Template and rewrite the readme (#10)

= 1.2.0 =

* Redesign the single post template: summary and author details under the title, featured image above or below, sticky table of contents, share buttons and related posts (#7)
* Show social icons for the author's profile links in the author box (#8)

= 1.1.0 =

* Add an E-E-A-T single post layout: author byline, quick answer, disclosure, FAQ, sources and author box (#3)
* Add Article, Person and FAQPage schema to posts (#4)

= 1.0.0 =

* Initial release.

