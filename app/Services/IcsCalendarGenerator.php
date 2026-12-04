<?php

namespace App\Services;

use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Support\Str;

class IcsCalendarGenerator
{
    public function generate(Event $event): string
    {
        $timezone = 'Asia/Makassar';
        $date = $event->event_date?->copy()->setTimezone($timezone) ?? now($timezone);
        $description = Str::of(strip_tags((string) $event->content))->squish()->limit(400, '...')->toString();
        $url = route('informasi.detail', $event);
        $uid = "event-{$event->id}@man2samarinda.sch.id";
        $dtStamp = now('UTC')->format('Ymd\THis\Z');

        [$dtStartLine, $dtEndLine] = $this->formatTimeLines($date, $event->event_time, $timezone);

        $lines = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//MAN 2 Samarinda//Portal Kegiatan//ID',
            'CALSCALE:GREGORIAN',
            'METHOD:PUBLISH',
            'BEGIN:VEVENT',
            "UID:{$uid}",
            "DTSTAMP:{$dtStamp}",
            $dtStartLine,
            $dtEndLine,
            'SUMMARY:'.$this->escapeText($event->title),
            'LOCATION:'.$this->escapeText((string) $event->location),
            'DESCRIPTION:'.$this->escapeText($description),
            "URL:{$url}",
            'END:VEVENT',
            'END:VCALENDAR',
        ];

        return implode("\r\n", $lines)."\r\n";
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function formatTimeLines(Carbon $date, ?string $eventTime, string $timezone): array
    {
        if (is_string($eventTime) && preg_match_all('/(\d{1,2})[:.](\d{2})/', $eventTime, $matches) && count($matches[0]) >= 1) {
            $start = $date->copy()->setTime((int) $matches[1][0], (int) $matches[2][0], 0);
            $end = isset($matches[1][1])
                ? $date->copy()->setTime((int) $matches[1][1], (int) $matches[2][1], 0)
                : $start->copy()->addHours(2);

            if ($end->lte($start)) {
                $end = $start->copy()->addHour();
            }

            return [
                "DTSTART;TZID={$timezone}:".$start->format('Ymd\THis'),
                "DTEND;TZID={$timezone}:".$end->format('Ymd\THis'),
            ];
        }

        return [
            'DTSTART;VALUE=DATE:'.$date->format('Ymd'),
            'DTEND;VALUE=DATE:'.$date->copy()->addDay()->format('Ymd'),
        ];
    }

    private function escapeText(string $value): string
    {
        return str_replace(
            ['\\', "\r\n", "\n", "\r", ';', ','],
            ['\\\\', '\n', '\n', '\n', '\;', '\,'],
            $value
        );
    }
}
