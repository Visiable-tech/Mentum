<?php

namespace Tests\Feature;

use App\Support\MentumBlog;
use Tests\TestCase;

class MentumBlogFrontendTest extends TestCase
{
    public function test_article_headings_are_unique_and_untrusted_html_is_removed(): void
    {
        $row = (object) [
            'rich_body' => true,
            'body' => '<p>Introduction</p><h2>Study plan</h2><script>alert(1)</script><h3>Study plan</h3><img src="/images/student.png" onerror="alert(1)"><a href="javascript:alert(1)">Bad link</a>',
        ];
        $sections = [(object) ['title' => 'Study plan', 'body' => '<p>Revision notes</p>']];
        $result = MentumBlog::articleContent($row, $sections);
        $ids = array_column($result['toc'], 'id');
        $this->assertCount(3, $ids);
        $this->assertCount(3, array_unique($ids));
        foreach($ids as $id) $this->assertStringContainsString('id="'.$id.'"', $result['html']);
        $this->assertStringNotContainsString('<script', $result['html']);
        $this->assertStringNotContainsString('onerror=', $result['html']);
        $this->assertStringNotContainsString('javascript:', $result['html']);
        $this->assertStringContainsString('loading="lazy"', $result['html']);
        $this->assertStringContainsString('Revision notes', $result['html']);
    }

    public function test_legacy_plain_text_is_not_rendered_as_html(): void
    {
        $result = MentumBlog::articleContent((object) ['rich_body' => false, 'body' => "<b>Plain text</b>\nSecond line"], []);
        $this->assertStringContainsString('&lt;b&gt;Plain text&lt;/b&gt;', $result['html']);
        $this->assertStringNotContainsString('<b>Plain text</b>', $result['html']);
        $this->assertSame([], $result['toc']);
    }
}
