<?php

namespace App\Support;

use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class ShareLinks
{
    /**
     * Build social share URLs for a public detail page.
     *
     * @return array{url: string, whatsapp: string, telegram: string, facebook: string, x: string}
     */
    public static function for(string $url, string $title): array
    {
        $encodedUrl = urlencode($url);
        $encodedTitle = urlencode($title);

        return [
            'url' => $url,
            'whatsapp' => 'https://api.whatsapp.com/send?text='.urlencode($title.' - '.$url),
            'telegram' => "https://t.me/share/url?url={$encodedUrl}&text={$encodedTitle}",
            'facebook' => "https://www.facebook.com/sharer/sharer.php?u={$encodedUrl}",
            'x' => "https://twitter.com/intent/tweet?text={$encodedTitle}&url={$encodedUrl}",
        ];
    }

    public static function previewHtml(
        ?string $title,
        ?string $slug,
        ?string $content,
        string $prefix,
        string $fallbackTitle,
        string $fallbackSlug,
        string $fallbackExcerpt,
    ): HtmlString {
        $resolvedTitle = e(filled($title) ? $title : $fallbackTitle);
        $generatedSlug = filled($slug) ? $slug : (Str::slug((string) $title) ?: $fallbackSlug);
        $resolvedSlug = e($generatedSlug);
        $excerpt = Str::of(strip_tags((string) $content))->squish()->limit(110, '...')->toString();
        $resolvedExcerpt = e($excerpt !== '' ? $excerpt : $fallbackExcerpt);

        return new HtmlString(
            "<div class='rounded-lg border border-gray-200 bg-gray-50 p-3 text-xs dark:border-gray-700 dark:bg-gray-800/60'>"
            ."<div class='truncate text-[11px] text-emerald-700 dark:text-emerald-400'>man2samarinda.sch.id/{$prefix}/{$resolvedSlug}</div>"
            ."<div class='mt-0.5 font-semibold text-gray-900 dark:text-white'>{$resolvedTitle}</div>"
            ."<div class='mt-1 line-clamp-2 text-gray-600 dark:text-gray-300'>{$resolvedExcerpt}</div>"
            .'</div>'
        );
    }
}
