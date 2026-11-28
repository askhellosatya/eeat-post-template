# EEAT Post Template

A writer-friendly single post template for WordPress that adds E-E-A-T signals
(experience, expertise, authoritativeness, trust): an author byline with
credentials, published and updated dates, a quick answer box, a disclosure
notice, an FAQ, an author bio box and Article, Person and FAQPage schema.

By [HelloSatya](https://hellosatya.com) · Satyam Vishwakarma

## Try it in your browser

[Open it in WordPress Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/askhellosatya/eeat-post-template/main/.wordpress-org/blueprints/blueprint.json):
a temporary WordPress site with the latest release installed. Nothing is saved.

## Requirements

- WordPress 6.5 or later
- PHP 7.4 or later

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
