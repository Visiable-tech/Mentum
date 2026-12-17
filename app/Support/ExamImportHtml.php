<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

final class ExamImportHtml
{
    private const TAGS = ['p','div','br','strong','b','em','i','u','s','strike','span','sup','sub','ul','ol','li','table','thead','tbody','tr','th','td','img','h1','h2','h3','h4','blockquote','pre','code'];

    public static function plain(?string $text): string
    {
        return nl2br(htmlspecialchars(trim($text ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'), false);
    }

    // Never pass spreadsheet HTML or arbitrary URLs directly to the WYSIWYG editor.
    public static function clean(?string $html): string
    {
        $source = new DOMDocument('1.0', 'UTF-8');
        $source->loadHTML('<?xml encoding="UTF-8"><div id="import-root">'.($html ?? '').'</div>', LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        $root = $source->getElementById('import-root');
        if (!$root) {
            return '';
        }
        $output = new DOMDocument('1.0', 'UTF-8');
        $wrapper = $output->createElement('div');
        $output->appendChild($wrapper);
        foreach ($root->childNodes as $child) {
            self::copy($child, $wrapper, $output);
        }
        $result = '';
        foreach ($wrapper->childNodes as $child) {
            $result .= $output->saveHTML($child);
        }
        return trim($result);
    }

    private static function copy(DOMNode $node, DOMNode $parent, DOMDocument $output): void
    {
        if ($node->nodeType === XML_TEXT_NODE) {
            $parent->appendChild($output->createTextNode($node->nodeValue ?? ''));
            return;
        }
        if (!$node instanceof DOMElement || !in_array($node->tagName, self::TAGS, true)) {
            return;
        }
        $tag = $node->tagName;
        $el = $output->createElement($tag);
        if ($tag === 'img') {
            $src = $node->getAttribute('src');
            if (!preg_match('~^/admin/examinations/editor-image/[a-f0-9-]+\.(png|jpg|webp)$~D', $src)) {
                return;
            }
            $el->setAttribute('src', $src);
            $el->setAttribute('alt', $node->getAttribute('alt'));
        }
        foreach (['width','height','rowspan','colspan'] as $attr) {
            $value = $node->getAttribute($attr);
            if (ctype_digit($value) && (int) $value > 0 && (int) $value <= 2000) {
                $el->setAttribute($attr, $value);
            }
        }
        $parent->appendChild($el);
        foreach ($node->childNodes as $child) {
            self::copy($child, $el, $output);
        }
    }

    public static function meaningful(string $html): bool
    {
        return trim(html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8'), " \t\n\r\0\x0B\xc2\xa0") !== '' || str_contains($html, '<img ');
    }

    public static function fingerprint(int $mapping, string $language, string $html): string
    {
        // Keep case (important in scientific notation), super/subscripts and image identifiers.
        $html = preg_replace('~<img\b[^>]*\bsrc="([^"]+)"[^>]*>~i', ' [image:$1] ', $html);
        $html = preg_replace('~<(\/?(?:sup|sub))\b[^>]*>~i', ' [$1] ', $html);
        $html = preg_replace('~</?(?:p|div|br|li|td|th|tr|h[1-4])\b[^>]*>~i', ' ', $html);
        $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = trim(preg_replace('/\s+/u', ' ', $text) ?? $text);
        return hash('sha256', $mapping.'|'.$language.'|'.$text);
    }
}
