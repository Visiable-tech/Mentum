<?php

namespace App\Support;

use DOMDocument;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class MentumBlog
{
    public static function published()
    {
        return DB::table('publications as p')
            ->leftJoin('publication_categories as c', function ($join) {
                $join->on('c.id', '=', 'p.category_id')->where('c.kind', 'blog');
            })
            ->where('p.kind', 'blog')
            ->whereNotNull('p.published_at')
            ->where('p.published_at', '<=', now())
            ->select('p.*', 'c.name as category_name');
    }

    public static function latest(int $limit = 3)
    {
        return self::published()->orderByDesc('p.published_at')->orderByDesc('p.id')->limit($limit)->get();
    }

    public static function related(object $row)
    {
        $query = self::published()->where('p.id', '!=', $row->id);
        if ($row->category_id !== null) {
            $query->orderByRaw('CASE WHEN p.category_id = ? THEN 0 ELSE 1 END', [$row->category_id]);
        }
        return $query->orderByDesc('p.published_at')->orderByDesc('p.id')->limit(3)->get();
    }

    public static function summary(object $row, int $length = 145): string
    {
        $source = trim((string) ($row->description ?? '')) ?: (string) ($row->body ?? '');
        $plain = html_entity_decode(strip_tags($source), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return Str::limit(Str::squish($plain), $length);
    }

    public static function cover(object $row): ?string
    {
        return !empty($row->cover) ? asset('storage/'.ltrim($row->cover, '/')) : null;
    }

    /**
     * Sanitize existing rich text, then generate stable unique heading IDs.
     * Older plain-text records remain plain text. Never trust user-authored HTML.
     */
    public static function articleContent(object $row, iterable $sections): array
    {
        $html = !empty($row->rich_body)
            ? BlogHtml::clean($row->body ?? '')
            : '<p>'.nl2br(e((string) ($row->body ?? '')), false).'</p>';

        foreach ($sections as $section) {
            $html .= '<h2>'.e($section->title).'</h2>'.BlogHtml::clean($section->body ?? '');
        }

        $doc = new DOMDocument('1.0', 'UTF-8');
        $doc->loadHTML('<?xml encoding="UTF-8"><html><body>'.$html.'</body></html>', LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        $body = $doc->getElementsByTagName('body')->item(0);
        $toc = [];
        $used = [];
        if ($body) {
            foreach ($body->getElementsByTagName('*') as $element) {
                $tag = strtolower($element->tagName);
                if (in_array($tag, ['h2', 'h3', 'h4', 'h5'], true)) {
                    $label = Str::squish($element->textContent);
                    if ($label === '') continue;
                    $base = 'blog-section-'.(Str::slug($label) ?: 'heading');
                    $id = $base;
                    $counter = 2;
                    while (isset($used[$id])) $id = $base.'-'.$counter++;
                    $used[$id] = true;
                    $element->setAttribute('id', $id);
                    $toc[] = ['id' => $id, 'label' => $label, 'level' => (int) substr($tag, 1)];
                } elseif ($tag === 'img') {
                    $element->setAttribute('loading', 'lazy');
                    $element->setAttribute('decoding', 'async');
                    if (!$element->hasAttribute('alt')) $element->setAttribute('alt', '');
                }
            }
        }
        $output = '';
        foreach ($body?->childNodes ?? [] as $child) {
            $output .= $doc->saveHTML($child);
        }
        $text = Str::squish($body?->textContent ?? '');
        $words = preg_match_all('/[\p{L}\p{N}]+/u', $text) ?: 0;
        return ['html' => $output, 'toc' => $toc, 'minutes' => max(1, (int) ceil($words / 220))];
    }
}
