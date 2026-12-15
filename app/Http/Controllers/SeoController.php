<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Page;
use App\Models\Post;
use App\Models\Setting;
use Illuminate\Http\Response;

/** sitemap.xml, robots.txt and llms.txt, generated from the CMS. */
class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $urls = [];
        foreach (Page::where('is_published', true)->where('noindex', false)->get() as $p) {
            $urls[] = ['loc' => $p->url(), 'lastmod' => $p->updated_at, 'priority' => $p->slug === 'home' ? '1.0' : '0.8'];
        }
        foreach (Company::published()->get() as $c) {
            $urls[] = ['loc' => route('portfolio.show', $c->slug), 'lastmod' => $c->updated_at, 'priority' => '0.7'];
        }
        foreach (Post::published()->get() as $p) {
            $urls[] = ['loc' => route('insights.show', $p->slug), 'lastmod' => $p->updated_at, 'priority' => '0.6'];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
        foreach ($urls as $u) {
            $xml .= '  <url><loc>'.e($u['loc']).'</loc><lastmod>'.$u['lastmod']->toAtomString().'</lastmod><priority>'.$u['priority'].'</priority></url>'."\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(): Response
    {
        if (config('app.noindex') || ! Setting::get('allow_indexing', true)) {
            return response("User-agent: *\nDisallow: /\n", 200, ['Content-Type' => 'text/plain']);
        }
        $lines = ["User-agent: *", "Allow: /", "Disallow: /admin", ""];
        $ai = ['GPTBot', 'OAI-SearchBot', 'ChatGPT-User', 'ClaudeBot', 'Claude-SearchBot', 'PerplexityBot', 'Google-Extended', 'Applebot-Extended', 'CCBot'];
        foreach ($ai as $bot) {
            $lines[] = "User-agent: {$bot}";
            $lines[] = Setting::get('allow_ai_crawlers', true) ? 'Allow: /' : 'Disallow: /';
            $lines[] = '';
        }
        $lines[] = 'Sitemap: '.url('sitemap.xml');

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain']);
    }

    /** A plain-language guide to the site for AI answer engines (llmstxt.org). */
    public function llms(): Response
    {
        $name = Setting::get('site_name', 'Giwandra Capital');
        $summary = Setting::get('llms_summary') ?: Setting::get('seo_description');
        $out = "# {$name}\n\n> {$summary}\n\n";
        $out .= "Legal name: ".Setting::get('legal_name')."\n";
        $out .= "Address: ".str_replace("\n", ', ', (string) Setting::get('address'))."\n";
        $out .= "Contact: ".Setting::get('email')."\n\n";
        $out .= "## Pages\n\n";
        foreach (Page::where('is_published', true)->where('noindex', false)->orderBy('nav_order')->get() as $p) {
            $out .= "- [{$p->title}]({$p->url()})".($p->seo_description ? ": {$p->seo_description}" : '')."\n";
        }
        $out .= "\n## Portfolio companies\n\n";
        foreach (Company::published()->get() as $c) {
            if ($c->isPlaceholder()) {
                continue;
            }
            $out .= "- [{$c->name}](".route('portfolio.show', $c->slug)."): {$c->sector}. {$c->summary}".($c->legal_name ? " Legal entity: {$c->legal_name}." : '')."\n";
        }
        $out .= "\n## Insights\n\n";
        foreach (Post::published()->get() as $p) {
            $out .= "- [{$p->title}](".route('insights.show', $p->slug)."): {$p->excerpt}\n";
        }

        return response($out, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
