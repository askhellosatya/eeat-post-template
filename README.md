<p align="center"><img src=".wordpress-org/banner-1544x500.png" alt="HS EEAT Single Post Template: posts readers trust. Author box, table of contents, FAQ schema." width="100%"></p>

# <img src=".wordpress-org/icon-128x128.png" alt="" width="40" height="40" align="top"> HS EEAT Single Post Template

**A clean single post template for WordPress that builds reader trust: author box with credentials, sticky table of contents, FAQ, sources and E-E-A-T schema.**

Every post shows who wrote it, why they know the topic, when it was updated and where the facts come from, and tells search engines the same with structured data. Writers fill in a few plain fields; the plugin does the layout and the schema.

By [HelloSatya](https://hellosatya.com) · Satyam Vishwakarma

[**Try it in your browser →**](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/askhellosatya/hs-eeat-single-post-template/main/.wordpress-org/blueprints/blueprint.json)
A temporary WordPress site with the latest release and a sample post. Nothing is saved.

## What you get

![The single post template: title, summary, author details and featured image, with a sticky table of contents, share buttons and related posts.](.wordpress-org/screenshot-1.png)

- **Author byline and author box:** photo, job title, credentials, expertise, social icons, "Reviewed by" and an editorial policy link.
- **Summary, disclosure, FAQ and sources** from one "E-E-A-T details" box under the editor.
- **Sticky table of contents** from the post's headings, **share buttons** (plain links, no trackers) and **related posts**.
- **Schema:** BlogPosting, Person, publisher, reviewer and FAQPage as JSON-LD. Skipped automatically when an SEO plugin already adds schema.
- **Any theme:** a block template for block themes, a PHP template for classic themes, or the parts inside your theme's own layout. One column on phones.

<table>
<tr>
<td width="50%"><img src=".wordpress-org/screenshot-2.png" alt="FAQ, sources and the author box with social icons, beside the sticky sidebar."><br><sub>FAQ, sources and the author box with social icons</sub></td>
<td width="50%"><img src=".wordpress-org/screenshot-3.png" alt="On phones: one column with the table of contents folded into the top."><br><sub>One column on phones</sub></td>
</tr>
<tr>
<td><img src=".wordpress-org/screenshot-4.png" alt="The E-E-A-T details box under the post editor."><br><sub>The E-E-A-T details box in the editor</sub></td>
<td><img src=".wordpress-org/screenshot-5.png" alt="Author expertise fields in the user profile."><br><sub>Author expertise in the user profile</sub></td>
</tr>
</table>

## Quick start

1. Install and activate the plugin.
2. **Users → Profile:** add your job title, credentials, expertise and profile links.
3. **Edit a post:** fill in the E-E-A-T details box (summary, disclosure, FAQ, sources, reviewer).
4. Optional: **Settings → HS EEAT Single Post Template** for placement, featured image position, sidebar parts, editorial policy, default disclosure, schema and accent colour.

## Requirements

- WordPress 6.5 or later (6.7 or later for the block theme template)
- PHP 7.4 or later

## For developers

| Where | What |
|---|---|
| `templates/single-post.php` | Two-column template for classic themes |
| `src/Blocks/Blocks.php` | `single-eeat-post` block template for block themes, and the **E-E-A-T section** block |
| `templates/parts/` | One template per part; override in `<theme>/hs-eeat-single-post-template/parts/` |
| `src/Frontend/Schema.php` | JSON-LD graph |

Filters: `eeat_pt_post_types`, `eeat_pt_post_data`, `eeat_pt_schema`, `eeat_pt_seo_plugin_active`,
`eeat_pt_block_template`, `eeat_pt_share_networks`, `eeat_pt_related_query`, `eeat_pt_template`.
Settings and post data use the `eeat_pt_` prefix. Icons come from the core Social Icons block.

## Development

Built on [wordpress-plugin-boilerplate](https://github.com/wpgenius/wordpress-plugin-boilerplate).
The plugin runs straight from the checkout; Composer and npm are for development tools only.


**WordPress in Docker** (mounts this repo as the plugin):

```bash
cp .env.example .env
```

```bash
docker compose up -d
```

WordPress runs at http://localhost:8000 and phpMyAdmin at http://localhost:8080.
Change `WP_HTTP_PORT` / `PMA_HTTP_PORT` in `.env` if those ports are taken.

**Code checks** (Composer and npm are for development tools only):

```bash
composer install
```

| Command | What it does |
|---|---|
| `composer lint` | PHP syntax check |
| `composer phpcs` / `composer phpcbf` | WordPress Coding Standards (check / auto-fix) |
| `composer phpstan` | Static analysis: wrong types, missing methods, unchecked `false`/`WP_Error` (level in `phpstan.neon.dist`) |
| `composer test` | Unit tests (PHPUnit + Brain Monkey, no WordPress needed) |
| `npm run env -- start` then `npm run test:integration` | Integration tests in a real WordPress (wp-env, needs Docker): activation, uninstall, REST, AJAX permissions. `npm run test:integration:multisite` runs them as a network. `npm run env -- stop` when done |
| `composer make-pot` | Regenerate `languages/*.pot` |
| `npm ci` | Install the JS tools |
| `npm run build` / `npm start` | Build the blocks into `build/` (once / watch) |
| `npm run lint` | JS and CSS lint |
| `bin/presubmit/run.sh` | Pre-submission checks in WordPress Playground (no Docker): Plugin Check with experimental checks, and a `WP_DEBUG` run on the lowest and newest PHP. See [Submitting to WordPress.org](#submitting-to-wordpressorg) |

Commit `build/` after changing a block; CI fails if it is out of date. `npm run build`
also adds the `ABSPATH` guard to the generated `build/*/*.asset.php` files
(`bin/asset-guard.js`).

**Claude Code skills.** [`.claude/skills/`](.claude/skills/) holds two skills from
[WordPress/agent-skills](https://github.com/WordPress/agent-skills), which Claude Code
loads in this repo: plugin development (hooks, lifecycle, Settings API, security) and
the WordPress.org directory guidelines (GPL, naming, Plugin Check). A monthly workflow
opens a pull request when they change upstream. They are not part of the plugin zip.

## How changes ship

```
issue  →  branch  →  pull request (Closes #N)  →  squash merge to main  →  automatic release  →  deploy (if enabled)
```

- **`main` is protected.** Changes go through pull requests, merged with squash.
  Repository admins can still bypass the rules (e.g. a quick edit on GitHub).
- **Every PR closes an issue** (you can switch this off: `bin/setup-github.sh --linked-issue off`). The *Linked issue* check fails a PR whose
  description has no `Closes #N`. One request with several changes = one issue per
  change, delivered in one PR.
- **CI** runs on every PR and must pass before merging: PHP 7.4–8.5 syntax, unit tests, integration tests in WordPress (lowest supported and latest), PHPCS, PHPStan, JS/CSS lint, block build and WordPress Plugin Check.
  Plugin Check fails when `Tested up to` in `readme.txt` is behind the latest WordPress,
  so bump it after testing each new WordPress version. 
- **Releases are automatic.** On each merge to `main`, the
  [Release workflow](.github/workflows/release.yml):
  1. releases only if the plugin zip would change: it compares the package
     (everything [`.distignore`](.distignore) doesn't exclude) with the last
     release. Docs, CI and config changes don't release;
  2. bumps the version: patch by default, or minor/major when the PR has the
     `release:minor` / `release:major` label;
  3. writes the changelog (one line per closed issue, using the issue title) and
     the new version into `readme.txt` and the plugin header, and commits that to
     `main`. Issue titles are what users read, so write them for users and never
     name trademarks such as "Gutenberg" (say "block editor"). Label dev-only
     issues (CI, tooling, tests) `changelog:skip` to leave them out;
  4. tags the commit and publishes a GitHub release with the plugin zip
     (`releases/latest/download/<slug>.zip`).
- **Deploys are off by default.** See below.

## License

GPL-3.0-or-later. See [LICENSE](LICENSE).
