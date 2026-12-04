# Progressive Marketing Concepts website

High-end custom WordPress theme for Progressive Marketing Concepts.

- **Staging:** https://pmc.yroc.host (SiteGround), auto-deployed from GitHub
- **Production:** https://progressivemarketing.pro (Namecheap cPanel), auto-deployed from `main`

```
wp-content/themes/progressive-marketing/    the theme
.github/workflows/deploy-staging.yml        auto-deploy to SiteGround staging
.github/workflows/deploy-production.yml     auto-deploy to Namecheap production (pushes to main)
```

## Messaging rule

About **85% the client's future, 15% our services.** Lead with what the business owner's life looks like after working with us (found first, trusted on sight, chosen again and again). Services appear as "how we get you there." Every number on the site comes from a real client report; illustrations are labeled as illustrations.

## Pages

Activating the theme creates every page, the menus, a static front page, and `/%postname%/` permalinks. It never overwrites existing pages.

| URL | What it is |
| --- | --- |
| `/` | Home: the future, proof, industries, services, FAQ |
| `/services/` | Services hub |
| `/services/driveby-review-guard/`, `/services/ripple/`, `/services/website-builds/` | The three services |
| `/industries/` | All industry categories |
| `/industries/{category}/` | Category page listing its industries (10 categories) |
| `/industries/{category}/{industry}/` | One page per industry (79 industries) |
| `/growth360/` + `/growth360/{veterinary, automotive}/` | Growth360 editions (from vet. and danm. landing pages) |
| `/case-studies/` | Results with drag-to-compare before/after map grids |
| `/about-us/`, `/contact-us/` | About, contact |
| `/llms.txt` | Plain-language summary of the business for AI assistants |

## Industries

All categories and industries live in `inc/industries.php`. To add an industry, add one line to its category's `industries` list (name, business noun, four real searches, a one-line future). The next deploy creates the page automatically. `featured` categories show on the home page and in the menu.

## Landing pages (moved from the HighLevel subdomains)

| Page | Was | Edition | Rep |
| --- | --- | --- | --- |
| `/danm/` | danm.progressivemarketing.pro | Automotive | Dan Mikals |
| `/tomm/` | tomm.progressivemarketing.pro | Automotive | Tom Middaugh |
| `/auto/` | auto.progressivemarketing.pro | Automotive | none |
| `/vet/` | vet.progressivemarketing.pro | Veterinary | Dan Mikals |
| `/medical/` | medical.progressivemarketing.pro | Medical | Dan Mikals |

Also: `/review-guard/` (PMC Review Guard, built from the build brief; indexable, in the sitemap) with its checkout at `/review-guard/start/`, and `/free-trial/`, the general checkout that every main-site "start trial" button uses.

The Review Guard page hides the "~75% reported removal rate" figure until PMC confirms what it measures; switch it on under Appearance → Customize → Landing pages & checkout. CTA clicks send a `pmc_cta_click` event to Google Tag Manager / GA4 when either is installed, and every embedded form carries `utm_campaign=<page>` so HighLevel shows where each registration came from.

Each has a focused layout (no main menu), is `noindex`, and is left out of the sitemap. Every "Start my Executive Evaluation" button goes to `/{page}/start/`, which embeds that page's HighLevel order form, so HighLevel still takes payment and creates the contact. Reps and pages are defined in `inc/landing.php`.

### Moving DNS off HighLevel without breaking forms or payments

HighLevel funnels (order forms, checkout) only load on a domain connected to HighLevel. Before pointing the subdomains at the new hosting:

1. In HighLevel, connect a new subdomain that stays on HighLevel, e.g. `go.progressivemarketing.pro` (Settings → Domains), and move each trial/order-form funnel step onto it (e.g. `go.progressivemarketing.pro/vet-trial`).
2. In WordPress → Appearance → Customize → **Landing pages & checkout**, paste each new checkout URL.
3. Check each `/{page}/start/` page shows the form and a test submission lands in HighLevel.
4. Point `danm`, `tomm`, `auto`, `vet`, and `medical` at the new hosting (as aliases of the WordPress site). The theme forwards them automatically: `vet.progressivemarketing.pro` → `/vet/`, and old `/trial-form` or `/order-form` links → `/vet/start/`.

Plain lead forms (no payment) can be embedded anywhere with `[ghl_form id="FORM_ID"]`; they don't need a HighLevel domain.

## Editing content

All copy lives in `wp-content/themes/progressive-marketing/inc/content.php`: services, industries, Growth360 editions, case studies, FAQs, testimonials.

**Draft copy:** set `'draft' => true` on any service to show logged-in editors a yellow "Draft copy" badge while copy is unfinished. Visitors never see it.

Phone, email, trial button link, HighLevel form ID, and Growth360 evaluation links: **Appearance → Customize → Progressive Marketing**.

## AI search optimization

- JSON-LD structured data on every page: ProfessionalService (with offer catalog), WebSite, Service, BreadcrumbList, FAQPage.
- `/llms.txt` generated from the same content, so it never drifts from the site.
- `robots.txt` explicitly allows AI crawlers (GPTBot, ClaudeBot, PerplexityBot, Google-Extended and others) on production.
- Staging (`*.yroc.host`) is automatically `noindex` and blocked in robots.txt. Production becomes indexable on its own once the site moves to progressivemarketing.pro.
- If Yoast, Rank Math, or AIOSEO is installed, the theme stops printing its own meta tags and defers to the plugin.

## HighLevel

WordPress runs the site. HighLevel handles forms, the trial checkout, and the CRM.

- "Start free trial" / "See your future" buttons go to the HighLevel trial order form (Customizer).
- Contact page embeds a HighLevel form when you paste its form ID in the Customizer.
- Shortcodes for any page: `[ghl_form id="FORM_ID"]` and `[ghl_calendar id="CALENDAR_ID"]`.

## Deploying to SiteGround staging

Every push to `main` or `claude/modest-sagan-6ge40q` that touches the theme lints the PHP and syncs the theme to staging over SSH with rsync. You can also run it from **Actions → Deploy theme to SiteGround staging → Run workflow**.

### One-time setup

1. **Create an SSH key** on your computer (no passphrase, so GitHub can use it):

   ```bash
   ssh-keygen -t ed25519 -N "" -C "github-deploy-pmc" -f pmc_deploy
   ```

2. **Add the public key to SiteGround:** Site Tools for pmc.yroc.host → **Devs → SSH Keys Manager → Import**. Paste the contents of `pmc_deploy.pub`.
3. **Find the SSH details** on the same page under **Manage → SSH Credentials**: hostname, username, and port (usually 18765).
4. **Add GitHub secrets** in yrocconsulting/pmc → Settings → Secrets and variables → Actions:

   | Secret | Value |
   | --- | --- |
   | `SITEGROUND_SSH_HOST` | SSH hostname from step 3, e.g. `ssh.yroc.host` or `gvam1234.siteground.biz` |
   | `SITEGROUND_SSH_USER` | SSH username from step 3, e.g. `u123-abcdefgh` |
   | `SITEGROUND_SSH_KEY` | Full contents of the private key file `pmc_deploy` (including the BEGIN/END lines) |

   Optional **variables** (Variables tab), only if yours differ:

   | Variable | Default |
   | --- | --- |
   | `SITEGROUND_SSH_PORT` | `18765` |
   | `SITEGROUND_THEME_DIR` | `www/pmc.yroc.host/public_html/wp-content/themes/progressive-marketing/` |

5. **Install WordPress** on pmc.yroc.host (Site Tools → WordPress → Install & Manage), run the workflow once, then activate **Progressive Marketing Concepts** under Appearance → Themes.

Delete the local `pmc_deploy` files once the secret is saved, or keep them somewhere safe.

## Deploying to production (Namecheap)

Every push to `main` that touches the theme syncs it to production over SSH, activates it, creates any missing pages and menu items, and purges the LiteSpeed cache. Run it by hand from **Actions → Deploy theme to production (Namecheap) → Run workflow**. Until the secrets below exist, runs are skipped rather than failed.

### One-time setup

1. **Create a key** on your computer (no passphrase):

   ```bash
   ssh-keygen -t ed25519 -N "" -C "github-deploy-pmc-prod" -f pmc_prod
   ```

2. **Authorize it in cPanel:** **Security → SSH Access → Manage SSH Keys → Import Key**. Paste the contents of `pmc_prod.pub` as the public key, save, then go back to the key list and click **Manage → Authorize**. (Imported keys don't work until authorized.)
3. **Add GitHub secrets** (yrocconsulting/pmc → Settings → Secrets and variables → Actions):

   | Secret | Value |
   | --- | --- |
   | `NAMECHEAP_SSH_HOST` | Your server's hostname from the cPanel sidebar ("Server Name", e.g. `server123.web-hosting.com`), or the server IP `66.29.153.167` |
   | `NAMECHEAP_SSH_USER` | Your cPanel username |
   | `NAMECHEAP_SSH_KEY` | Full contents of the private key file `pmc_prod` |

   Optional variables, only if yours differ: `NAMECHEAP_SSH_PORT` (default `21098`), `NAMECHEAP_THEME_DIR` (default `public_html/wp-content/themes/progressive-marketing/`), `NAMECHEAP_SITE_URL` (default `https://progressivemarketing.pro`).
4. **Install WordPress** on `progressivemarketing.pro` (Softaculous) or migrate the staging site there with All-in-One WP Migration, then run the workflow once.

The job uses the GitHub `production` environment, so you can require an approval before each production deploy under Settings → Environments → production → Required reviewers.

### SSL for the landing subdomains

AutoSSL only issues a certificate for a subdomain that exists in cPanel and resolves to this server. Add `vet`, `danm`, `tomm`, `auto`, and `medical` under cPanel **Domains** (document root `public_html`), switch their DNS records to the server, then run **SSL/TLS Status → Run AutoSSL**.

## Favicon

`assets/img/favicon.svg` (master), `favicon.ico` (16/32/48), `apple-touch-icon.png` (180), `icon-192.png`, `icon-512.png`. The theme outputs them automatically and serves `/favicon.ico`. Setting a Site Icon in Appearance → Customize → Site Identity overrides them (upload `icon-512.png` there if you want WordPress to manage it).

## Image credits

- Home hero photo (`assets/img/hero-vet.jpg`): Alexander Mass on Unsplash, https://unsplash.com/photos/e4f87NzUJsU, free under the Unsplash License. Replace it any time in Appearance → Customize → Progressive Marketing → Home hero image.
- Interior page photos (`assets/img/page-*.jpg`): free Unsplash License photos, all from images.unsplash.com (not Unsplash+). Photographers: Vadym Kudriavtsev and Myron Mott (showrooms), Frames For Your Heart (hotel lobby), Solen Feyissa (phone), Vitaly Gariev (friends on phone, handshake, phone call, doctor), Domenico Loia (desk), chansu shin and shawn kim (storefronts), Amari Shutters (handshake), Daniel Thomas (laptop), Alexander Mass (veterinary). The mapping of photo to page is in `pmc_page_images()` in `inc/content.php`.
- Override any page's photo by setting a Featured Image on that page in WordPress.
- Case-study map grids: PMC client reports.

## Local check

```bash
for f in $(find wp-content/themes/progressive-marketing -name '*.php'); do php -l "$f"; done
```
