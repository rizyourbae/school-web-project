<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Services\IcsCalendarGenerator;
use Illuminate\Http\Response;

class EventIcsController extends Controller
{
    public function __invoke(string $slug, IcsCalendarGenerator $generator): Response
    {
        $event = Event::query()
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $filename = ($event->slug ?: 'kegiatan-man2').'.ics';

        return response($generator->generate($event), 200, [
            'Content-Type' => 'text/calendar; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }
}
