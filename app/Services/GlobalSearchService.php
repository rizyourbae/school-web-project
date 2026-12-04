<?php

namespace App\Services;

use App\Models\Event;
use App\Models\Facility;
use App\Models\News;
use App\Models\Teacher;
use Illuminate\Support\Collection;

class GlobalSearchService
{
    /**
     * @return array{news: Collection<int, News>, events: Collection<int, Event>, teachers: Collection<int, Teacher>, facilities: Collection<int, Facility>}
     */
    public function search(string $query, int $limitPerGroup = 6): array
    {
        $term = trim($query);
        if (mb_strlen($term) < 2) {
            return [
                'news' => collect(),
                'events' => collect(),
                'teachers' => collect(),
                'facilities' => collect(),
            ];
        }

        $like = "%{$term}%";

        return [
            'news' => News::query()
                ->select(['id', 'title', 'slug', 'author', 'date', 'category', 'image'])
                ->published()
                ->where(function ($sub) use ($like): void {
                    $sub->where('title', 'like', $like)
                        ->orWhere('category', 'like', $like)
                        ->orWhere('author', 'like', $like);
                })
                ->latestPublished()
                ->limit($limitPerGroup)
                ->get(),
            'events' => Event::query()
                ->select(['id', 'title', 'slug', 'event_date', 'location', 'image'])
                ->published()
                ->where(function ($sub) use ($like): void {
                    $sub->where('title', 'like', $like)
                        ->orWhere('location', 'like', $like);
                })
                ->latestFirst()
                ->limit($limitPerGroup)
                ->get(),
            'teachers' => Teacher::query()
                ->select(['id', 'name', 'position', 'subject', 'category', 'photo'])
                ->where(function ($sub) use ($like): void {
                    $sub->where('name', 'like', $like)
                        ->orWhere('position', 'like', $like)
                        ->orWhere('subject', 'like', $like);
                })
                ->orderBy('name')
                ->limit($limitPerGroup)
                ->get(),
            'facilities' => Facility::query()
                ->select(['id', 'name', 'category', 'description', 'image'])
                ->where(function ($sub) use ($like): void {
                    $sub->where('name', 'like', $like)
                        ->orWhere('category', 'like', $like)
                        ->orWhere('description', 'like', $like);
                })
                ->orderBy('name')
                ->limit($limitPerGroup)
                ->get(),
        ];
    }
}
