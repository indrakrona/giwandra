<?php

namespace App\Support;

/** Removes scripts, event handlers and unsafe links from editor HTML. */
class Html
{
    private const TAGS = '<p><br><strong><b><em><i><u><s><a><h2><h3><h4><ul><ol><li><blockquote><table><thead><tbody><tr><th><td><img><figure><figcaption><hr><code><pre><span><sub><sup>';

    public static function clean(?string $html): string
    {
        $html = strip_tags((string) $html, self::TAGS);
        $html = preg_replace('/\s+on[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);
        $html = preg_replace('/(href|src)\s*=\s*(["\'])\s*(javascript|vbscript|data:text):[^"\']*\2/i', '$1="#"', $html);
        $html = preg_replace('/\sstyle\s*=\s*("[^"]*"|\'[^\']*\')/i', '', $html);

        return $html;
    }
}
