# Giwandra Capital website

Company profile website and CMS for Giwandra Capital, built with Laravel 13 and the Giwandra Capital design system (Summit mark, Ridgeline supergraphic, navy and gold, Space Grotesk and Inter).

## Stack

- **Laravel 13** (PHP 8.3+), Blade templates, plain CSS and vanilla JavaScript. No Node build step.
- **CMS: Filament 5** at `/admin`. It is open source under the MIT licence, so it is free forever, with no seat or site fees. It runs inside this Laravel app, uses the same database, and is themed with the Giwandra design system. See `docs/CMS.md`.
- **Database:** SQLite by default (one file, nothing to install). MySQL or PostgreSQL also work: change `DB_*` in `.env`.
- **Speed:** visitors get pages from a full-page cache that clears automatically whenever anything is saved in the CMS. Cached pages are served in a few milliseconds.

## Run it locally

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed          # creates tables and loads all current content
php artisan storage:link            # makes uploaded media public
php artisan cms:admin you@giwandra.com --name="Your Name"   # create a CMS account
php artisan serve
```

Site: http://localhost:8000 · CMS: http://localhost:8000/admin

## What the CMS manages

| Area | What you can do |
| --- | --- |
| Pages | Build any page from 16 design-system sections (hero, page header, figures, feature cards, image and text, numbered columns, statements, lists, process steps, people, SDG tags, portfolio grid, insights grid, rich text, Q&A, contact form, call to action). Drag to reorder, duplicate, hide from the menu, save as draft. |
| Portfolio | Companies with logo over cover photo, sector, description, gallery. Drag to reorder. |
| Insights | Articles with rich text, images and publish dates (schedule by setting a future date). |
| Media library | Upload many files at once, crop and edit images, alt text, folders. Every image field picks from the library or uploads on the spot. |
| Messages | Contact form inbox, with unread count, reply by email, optional email notifications and webhook (Zapier, Make, n8n, CRM). |
| Site settings | Company details, SEO defaults, AI (GEO) settings, analytics and pixel IDs, custom code, cookie banner text, contact form routing. |
| Dashboard | Built-in analytics: page views, visitors, top pages, traffic sources. |

## Search, AI answers and tracking

- **SEO:** per-page title, description, share image and noindex; canonical URLs; Open Graph; `sitemap.xml`; `robots.txt`; Google Search Console and Bing verification fields.
- **Structured data (JSON-LD):** Organization (with portfolio companies), WebSite, BreadcrumbList, Article, FAQPage.
- **GEO (generative engine optimisation):** `/llms.txt` summary for AI engines, built from the CMS; a switch to allow or block AI crawlers (GPTBot, ClaudeBot, PerplexityBot, Google-Extended and others).
- **Analytics:** built-in cookieless analytics, plus Google Analytics 4, Google Tag Manager, Microsoft Clarity, Meta Pixel, LinkedIn Insight Tag, TikTok Pixel and custom code. Paste the ID in Site settings and it is live.
- **Consent:** third-party tags load only after the visitor accepts the matching category (analytics or marketing) in the cookie banner. Google Consent Mode v2 is set to denied by default. Visitors can change their choice from "Cookie settings" in the footer.

## Legal pages

`/privacy-policy` and `/cookie-policy` are CMS pages written for Indonesia's Personal Data Protection Law (Law No. 27 of 2022) and its implementing regulation (GR 33/2026, in force from 16 January 2027). Have them reviewed by your legal counsel before launch, and update the cookie table if you add tools.

## Deploying

Any PHP 8.3+ host works (VPS with Nginx, Laravel Forge, Laravel Cloud, shared hosting with SSH). Point the web root at `public/`, set `APP_ENV=production`, `APP_DEBUG=false` and a real `APP_URL`, then:

```bash
composer install --no-dev --optimize-autoloader
php artisan migrate --force --seed
php artisan storage:link
php artisan optimize
php artisan filament:optimize
```

Add the scheduler to cron (`* * * * * php artisan schedule:run`) so old analytics are pruned after 25 months. Back up `database/database.sqlite` and `storage/app/public` (or your MySQL database).

## Live site on the Hostinger VPS

https://giwandra.com has been live since 20 December 2026. DNS is managed at IDwebhost (nameservers `srsx1`–`srsx4.idwebhost.id`): A records for `giwandra.com` and `www` point to the VPS at 31.97.67.61. The Docker Manager project is still called `giwandra-staging`, so it keeps its database and media volumes, but it now runs `deploy/hostinger/docker-compose.production.yml`: no password lock, indexing allowed, and `www.giwandra.com` plus the old staging address redirect permanently to https://giwandra.com.

## Staging setup (history)

Two Docker Manager projects on the VPS (the existing Traefik project handles HTTPS):

- `giwandra-builder` (`deploy/hostinger/builder-compose.yml`): builds the `giwandra-web:main` image on the VPS straight from this public repo.
- `giwandra-staging` (`deploy/hostinger/docker-compose.yml`): runs the site and the scheduler. SQLite and uploaded media live in Docker volumes, so they survive redeploys. On every start the container migrates, fills any empty content tables, creates the admin account from `ADMIN_EMAIL`/`ADMIN_PASSWORD` if it does not exist yet, and caches config and routes.

Staging is locked with a shared password (`STAGING_AUTH_USER` / `STAGING_AUTH_PASSWORD`) and sends noindex (`GIWANDRA_NOINDEX=true`). Remove both for production.

To deploy new code after pushing to `main`: redeploy `giwandra-builder` with a new `BUILD` value, then redeploy `giwandra-staging` with a new `DEPLOY_REV` value, using the content of `deploy/hostinger/docker-compose.production.yml`.
