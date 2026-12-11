<?php

namespace App\Support;

use DOMDocument;
use DOMElement;

class BlogHtml
{
    public static function clean(?string $html): string
    {
        $doc = new DOMDocument();
        $doc->loadHTML('<?xml encoding="UTF-8"><html><body>'.($html ?? '').'</body></html>', LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        $allowed = explode(' ', 'p br h2 h3 h4 h5 strong b em i u s ul ol li blockquote a img figure figcaption table thead tbody tfoot tr td th div span hr pre code');
        $nodes = iterator_to_array($doc->getElementsByTagName('*'));
        foreach (array_reverse($nodes) as $node) {
            $tag = strtolower($node->tagName);
            if (in_array($tag, ['html', 'body'], true)) {
                continue;
            }
            if (!in_array($tag, $allowed, true)) {
                $node->parentNode?->removeChild($node);
                continue;
            }
            foreach (iterator_to_array($node->attributes) as $attr) {
                $name = strtolower($attr->name);
                $value = trim($attr->value);
                $keep = ($tag === 'a' && $name === 'href') || ($tag === 'img' && in_array($name, ['src','alt'], true)) || (in_array($tag, ['td','th'], true) && in_array($name, ['colspan','rowspan'], true) && ctype_digit($value));
                if (in_array($name, ['href','src'], true)) {
                    $keep = $keep && (preg_match('~^https?://~i', $value) || preg_match('~^/(?![/\\\\])~', $value));
                }
                if (!$keep) {
                    $node->removeAttributeNode($attr);
                }
            }
        }
        $body = $doc->getElementsByTagName('body')->item(0);
        $out = '';
        foreach ($body?->childNodes ?? [] as $child) {
            $out .= $doc->saveHTML($child);
        }
        return $out;
    }
}
