<?php

namespace Database\Seeders;

use App\Filament\Pages\SiteSettings;
use App\Models\Company;
use App\Models\Media;
use App\Models\Page;
use App\Models\Post;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Moves the original site content into the CMS. Safe to re-run: it only
 * fills empty tables, so nothing edited in the CMS is overwritten.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->media();
        if (! Setting::query()->exists()) {
            Setting::put(SiteSettings::defaults());
        }
        if (! Company::query()->exists()) {
            $this->companies();
        }
        if (! Post::query()->exists()) {
            $this->posts();
        }
        if (! Page::query()->exists()) {
            $this->pages();
        }
    }

    private function media(): void
    {
        $alts = [
            'jakarta-skyline' => 'Aerial view of the Thamrin–Sudirman skyline in central Jakarta, with Wisma 46 at the centre',
            'strategy-session' => 'Two people mapping a strategy on a wall',
            'team-laptop' => 'A team working together around one laptop',
            'analytics' => 'Analytics dashboard on a laptop screen',
            'confidential' => 'Documents on a meeting table',
            'indra-jaya' => 'Portrait of Indra Jaya',
        ];
        foreach (['photos', 'team', 'portfolio', 'covers', 'logos', 'brand'] as $folder) {
            foreach (glob(public_path("images/{$folder}/*.{jpg,jpeg,png,webp,svg}"), GLOB_BRACE) as $file) {
                $path = "images/{$folder}/".basename($file);
                if (Media::where('path', $path)->exists()) {
                    continue;
                }
                $stem = pathinfo($file, PATHINFO_FILENAME);
                (new Media([
                    'path' => $path,
                    'name' => basename($file),
                    'folder' => $folder,
                    'alt' => $alts[$stem] ?? Str::headline(str_replace(['-white', '-clear'], '', $stem)),
                ]))->fillFileDetails()->save();
            }
        }
    }

    private function companies(): void
    {
        foreach (require database_path('seeders/content/portfolio.php') as $i => $c) {
            Company::create([
                'name' => $c['name'],
                'slug' => $c['slug'],
                'sector' => $c['sector'],
                'founded' => $c['founded'] ?? null,
                'legal_name' => $c['legal_name'] ?? null,
                'address' => $c['address'] ?? null,
                'website_url' => $c['url'] ?? null,
                'summary' => $c['summary'],
                'body' => implode("\n\n", $c['body'] ?? []),
                'role' => $c['role'] ?? null,
                'logo' => $c['logo'] ?? null,
                'logo_text' => $c['logo_text'] ?? null,
                'cover' => $c['cover'] ?? null,
                'cover_position' => $c['cover_position'] ?? 'center',
                'gallery' => $c['gallery'] ?? [],
                'sort_order' => $i,
            ]);
        }
    }

    private function posts(): void
    {
        foreach (require database_path('seeders/content/insights.php') as $p) {
            Post::create([
                'title' => $p['title'],
                'slug' => $p['slug'],
                'category' => $p['category'],
                'excerpt' => $p['excerpt'],
                'body' => collect($p['body'])->map(fn ($para) => '<p>'.e($para).'</p>')->implode("\n"),
                'image' => $p['image'],
                'author' => 'Giwandra Capital',
                'published_at' => $p['date'],
            ]);
        }
    }

    private static function b(string $type, array $data): array
    {
        return ['type' => $type, 'data' => $data];
    }

    private static function lines(array $items): string
    {
        return implode("\n", $items);
    }

    private function pages(): void
    {
        $home = require database_path('seeders/content/home.php');
        $about = require database_path('seeders/content/about.php');
        $approach = require database_path('seeders/content/approach.php');
        $sus = require database_path('seeders/content/sustainability.php');
        $opc = require database_path('seeders/content/opc.php');

        $pages = [
            ['home', 'Home', 0, false, 'Growth capital for Indonesia\'s next economy', [
                self::b('hero', $home['hero'] + ['primary_label' => 'Explore our portfolio', 'primary_url' => '/portfolio', 'secondary_label' => 'How we invest', 'secondary_url' => '/approach']),
                self::b('intro_stats', $home['intro'] + ['stats' => $home['stats']]),
                self::b('features', ['eyebrow' => 'Where we invest', 'title' => 'Four forces shaping the next decade.', 'lead' => 'We back companies where Indonesia\'s growth is heading: digital, creative, connected and cleaner.', 'columns' => 4, 'background' => 'raised', 'items' => $home['themes']]),
                self::b('portfolio_grid', ['eyebrow' => 'Portfolio', 'title' => 'A family of companies that make each other stronger.', 'limit' => 4, 'link_label' => 'See the full portfolio']),
                self::b('features', ['eyebrow' => 'Our approach', 'title' => 'More than capital.', 'lead' => 'Every company we back gets a seat at the table of a working group of businesses, and partners who have built companies themselves.', 'columns' => 3, 'background' => 'navy', 'items' => $home['approach'], 'link_label' => 'How we work with founders', 'link_url' => '/approach']),
                self::b('split', $home['sustainability'] + ['bullets' => self::lines([
                    'Skills and access: AI literacy, training and communities that open doors.',
                    'Good governance at every company, from the first board meeting.',
                    'The green economy as an explicit investment theme.',
                ]), 'image' => 'images/photos/team-laptop.jpg', 'image_alt' => 'A team working together around one laptop', 'ratio' => '4 / 5', 'image_side' => 'left', 'background' => 'light', 'link_label' => 'Our commitments', 'link_url' => '/sustainability']),
                $opc['home'],
                self::b('insights_grid', ['eyebrow' => 'Insights', 'title' => 'How we see what comes next.', 'limit' => 3]),
                self::b('cta', $home['cta'] + ['button_label' => 'Start a conversation', 'button_url' => '/contact']),
            ]],
            ['about', 'About', 1, true, null, [
                self::b('page_header', $about['hero']),
                self::b('story', ['items' => $about['story'], 'background' => 'light']),
                self::b('statements', ['items' => [['label' => 'Mission', 'text' => $about['mission']], ['label' => 'Vision', 'text' => $about['vision']]], 'background' => 'raised']),
                self::b('features', ['eyebrow' => 'Values', 'title' => 'What we hold ourselves to.', 'columns' => 5, 'background' => 'light', 'items' => $about['values']]),
                self::b('team', ['eyebrow' => 'Leadership', 'title' => 'Led by an operator.', 'people' => $about['leadership']]),
                self::b('cta', ['title' => 'Building something that matters?', 'text' => 'We would like to hear from founders, co-investors and partners who share a long view of Indonesia.', 'button_label' => 'Start a conversation', 'button_url' => '/contact']),
            ]],
            ['approach', 'Approach', 2, true, null, [
                self::b('page_header', $approach['hero']),
                self::b('features', ['eyebrow' => 'What we look for', 'title' => 'The companies we want to stand behind.', 'columns' => 4, 'background' => 'light', 'items' => $approach['look_for']]),
                self::b('split_list', ['eyebrow' => 'How we invest', 'title' => 'Build, back, scale.', 'body' => 'We are flexible about structure and firm about partnership. Whatever the model, we take an active ownership role.', 'style' => 'stack', 'items' => $approach['models'], 'background' => 'raised']),
                self::b('split_list', ['eyebrow' => 'The Giwandra platform', 'title' => 'Capabilities every company can call on.', 'body' => 'Our portfolio companies are also each other\'s partners. A new company joins a group that can market it, train it in AI, reach its customers and, one day, help it buy or sell a business.', 'style' => 'table', 'items' => array_map(fn ($r) => ['title' => $r['company'], 'text' => $r['capability']], $approach['platform']), 'background' => 'light']),
                self::b('steps', ['eyebrow' => 'Working with us', 'title' => 'From first conversation to long-term ownership.', 'items' => $approach['process'], 'background' => 'raised']),
                self::b('cta', ['title' => 'Raising capital or looking for a partner?', 'text' => 'Tell us about your company. We reply to every founder who writes to us.', 'button_label' => 'Start a conversation', 'button_url' => '/contact']),
            ]],
            ['portfolio', 'Portfolio', 3, true, 'Our portfolio companies', [
                self::b('page_header', ['eyebrow' => 'Portfolio', 'title' => 'Companies building Indonesia\'s new economy.', 'lead' => 'From artificial intelligence to advertising, consumer brands to marketplaces, our companies share one foundation and help each other grow.']),
                self::b('portfolio_grid', ['limit' => 0]),
                self::b('cta', ['title' => 'Join the portfolio.', 'text' => 'If you are building in AI, the creative economy, commerce or the green transition, we would like to meet you.', 'button_label' => 'Start a conversation', 'button_url' => '/contact']),
            ]],
            ['sustainability', 'Sustainability', 4, true, null, [
                self::b('page_header', $sus['hero']),
                self::b('features', ['columns' => 3, 'background' => 'light', 'items' => array_map(fn ($p) => ['icon' => $p['icon'], 'title' => $p['title'], 'text' => '', 'bullets' => self::lines($p['items'])], $sus['pillars'])]),
                self::b('pills', ['eyebrow' => 'Global goals', 'title' => 'Where our companies contribute.', 'body' => 'We map our portfolio to the United Nations Sustainable Development Goals where its work makes a real difference.', 'items' => array_map(fn ($s) => ['number' => (string) $s['number'], 'label' => $s['title']], $sus['sdgs']), 'background' => 'raised']),
                self::b('split', ['items' => [['title' => 'What we will not fund', 'text' => $sus['exclusions']], ['title' => 'Reporting', 'text' => $sus['reporting']]], 'image' => 'images/photos/strategy-session.jpg', 'image_alt' => 'Two people mapping a strategy on a wall', 'ratio' => '4 / 3', 'image_side' => 'left', 'background' => 'light']),
                self::b('cta', ['title' => 'Building for a cleaner, fairer economy?', 'text' => 'We are actively looking for companies in the green transition. Let\'s talk.', 'button_label' => 'Start a conversation', 'button_url' => '/contact']),
            ]],
            ['insights', 'Insights', 5, true, null, [
                self::b('page_header', ['eyebrow' => 'Insights', 'title' => 'Perspectives on Indonesia\'s next economy.', 'lead' => 'What we are learning about technology, creativity, sustainability and building companies that last.']),
                self::b('insights_grid', ['limit' => 0]),
            ]],
            ['contact', 'Contact', 6, false, null, [
                self::b('page_header', ['eyebrow' => 'Contact', 'title' => 'Let\'s talk.', 'lead' => 'Founders, co-investors, partners and journalists: tell us a little about yourself and we will reply within a few working days.']),
                self::b('contact_form', ['image' => 'images/photos/jakarta-skyline.jpg', 'success' => 'Thank you. Your message has reached us and we will be in touch soon.']),
            ]],
            ['one-person-companies', $opc['title'], 10, false, $opc['seo_title'], $opc['blocks']],
            ['privacy-policy', 'Privacy Policy', 90, false, 'How Giwandra Capital collects and protects personal data', [
                self::b('page_header', ['eyebrow' => 'Legal', 'title' => 'Privacy Policy', 'lead' => 'How PT Giwandra Capital International collects, uses and protects your personal data. Last updated: '.now()->format('j F Y').'.']),
                self::b('rich_text', ['width' => 'narrow', 'content' => file_get_contents(database_path('seeders/content/privacy-policy.html'))]),
            ]],
            ['cookie-policy', 'Cookie Policy', 91, false, 'How giwandra.com uses cookies and similar technologies', [
                self::b('page_header', ['eyebrow' => 'Legal', 'title' => 'Cookie Policy', 'lead' => 'Which cookies giwandra.com uses, why, and how you control them. Last updated: '.now()->format('j F Y').'.']),
                self::b('rich_text', ['width' => 'narrow', 'content' => file_get_contents(database_path('seeders/content/cookie-policy.html'))]),
            ]],
        ];

        foreach ($pages as [$slug, $title, $order, $nav, $seoTitle, $blocks]) {
            Page::create([
                'slug' => $slug,
                'title' => $title,
                'nav_order' => $order,
                'show_in_nav' => $nav,
                'show_in_footer' => $slug === 'one-person-companies',
                'seo_title' => $seoTitle,
                'seo_description' => $slug === 'one-person-companies' ? $opc['seo_description'] : null,
                'blocks' => $blocks,
            ]);
        }
    }
}
