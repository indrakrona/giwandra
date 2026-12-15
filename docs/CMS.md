# Giwandra CMS guide

## Why Filament

| Need | How Filament meets it |
| --- | --- |
| Free forever | MIT open-source licence. No per-user, per-site or update fees, ever. |
| Reliable | The most widely used admin framework for Laravel, actively maintained, built on Laravel and Livewire. |
| Easy to customise | Everything is plain PHP in `app/`: add a field, a section type or a whole new content type in a few lines. |
| Fast | Runs inside the site: no separate CMS server or API calls. Visitors get pages from a full-page cache. |

## Signing in

Go to `/admin`. Create accounts with `php artisan cms:admin email@giwandra.com --name="Name"`, or under **Settings → Team accounts** once signed in. Password reset by email works once `MAIL_*` is set in `.env`.

## Building a page

1. **Website → Pages → New page.** Give it a title; the web address fills in.
2. **Add a section** and pick a type. Each section is drawn with the design system, so pages stay on brand.
3. Drag sections to reorder, use the copy icon to duplicate, collapse them to see the outline.
4. Open **Search and sharing** to set the Google title, description and share image.
5. Turn **Show in main menu** on to add it to the navigation, and use **Menu order** to position it.
6. Untick **Published** to keep a draft. Drafts are visible only to signed-in editors.

## Images

Upload in **Media library** (several at once) or straight from any image field with the **+** button. Always add alt text: it helps accessibility and search. Logos for portfolio cards should be white on a transparent background.

## Analytics, pixels and cookies

**Settings → Site settings → Analytics and pixels.** Paste only the ID (for example `G-ABC123` or the 15-digit Meta Pixel ID). The cookie banner then asks visitors before loading it. Analytics tools load only after "Analytics" consent, and pixels and custom code only after "Marketing" consent.

## For developers

- Section types: `app/Cms/Blocks.php` (form) and `resources/views/blocks/{type}.blade.php` (output). Add both to create a new section type.
- Content types: `app/Filament/Resources/*`. Settings: `app/Filament/Pages/SiteSettings.php`.
- Admin theme: `app/Providers/Filament/AdminPanelProvider.php` and `resources/views/cms/admin-head.blade.php`.
- Consent and tags: `public/js/consent.js`. Cookieless analytics: `app/Http/Middleware/TrackPageView.php`. Page cache: `app/Http/Middleware/CachePage.php`.
- SEO endpoints: `app/Http/Controllers/SeoController.php`.
