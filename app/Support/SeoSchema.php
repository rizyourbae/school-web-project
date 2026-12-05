<?php

namespace App\Support;

use App\Models\News;

class SeoSchema
{
    /**
     * Build JSON-LD structured data for a NewsArticle and its BreadcrumbList.
     */
    public static function newsArticle(
        News $news,
        string $canonicalUrl,
        string $imageUrl,
        string $description,
    ): string {
        $publishedAt = ($news->published_at ?? $news->date)?->toIso8601String();
        $modifiedAt = ($news->updated_at ?? $news->date)?->toIso8601String();

        $graph = [
            [
                '@type' => 'NewsArticle',
                'mainEntityOfPage' => [
                    '@type' => 'WebPage',
                    '@id' => $canonicalUrl,
                ],
                'headline' => $news->title,
                'description' => $description !== '' ? $description : $news->title,
                'image' => [$imageUrl],
                'datePublished' => $publishedAt,
                'dateModified' => $modifiedAt,
                'articleSection' => $news->category ?: 'Berita',
                'author' => [
                    '@type' => 'Person',
                    'name' => $news->author ?: 'Humas MAN 2 Samarinda',
                ],
                'publisher' => [
                    '@type' => 'Organization',
                    'name' => 'MAN 2 Samarinda',
                    'logo' => [
                        '@type' => 'ImageObject',
                        'url' => asset('assets/img/icon-man2.png'),
                    ],
                ],
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    [
                        '@type' => 'ListItem',
                        'position' => 1,
                        'name' => 'Beranda',
                        'item' => route('home'),
                    ],
                    [
                        '@type' => 'ListItem',
                        'position' => 2,
                        'name' => 'Berita',
                        'item' => route('berita'),
                    ],
                    [
                        '@type' => 'ListItem',
                        'position' => 3,
                        'name' => $news->title,
                        'item' => $canonicalUrl,
                    ],
                ],
            ],
        ];

        return json_encode([
            '@context' => 'https://schema.org',
            '@graph' => $graph,
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    }
}
