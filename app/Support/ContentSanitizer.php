<?php

namespace App\Support;

class ContentSanitizer
{
    public static function html(string $content): string
    {
        $content = preg_replace(
            ['#<\s*b\b[^>]*>#i', '#<\s*/\s*b\s*>#i', '#<\s*i\b[^>]*>#i', '#<\s*/\s*i\s*>#i'],
            ['<strong>', '</strong>', '<em>', '</em>'],
            $content,
        );

        $content = preg_replace_callback(
            '#<span\b([^>]*)>(.*?)</span>#is',
            static function (array $matches): string {
                $attributes = $matches[1];
                $innerHtml = $matches[2];

                $isBold = preg_match('/font-weight\s*:\s*(bold|[6-9]00)/i', $attributes) === 1;
                $isItalic = preg_match('/font-style\s*:\s*italic/i', $attributes) === 1;

                if ($isBold) {
                    $innerHtml = '<strong>'.$innerHtml.'</strong>';
                }

                if ($isItalic) {
                    $innerHtml = '<em>'.$innerHtml.'</em>';
                }

                return $innerHtml;
            },
            $content,
        );

        return strip_tags($content, '<p><br><strong><em><ul><ol><li><h2><h3><h4><blockquote><a><img>');
    }
}
