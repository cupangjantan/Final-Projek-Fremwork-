<?php

namespace App\Http\Controllers;

use App\Services\ConflictDetector;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CalendarController extends Controller
{
    public const TYPES = ['semua', 'kuliah', 'tugas', 'agenda'];

    public function __invoke(Request $request, ConflictDetector $detector): View
    {
        $rawWeek = $request->query('week');
        try {
            $anchor = $rawWeek ? CarbonImmutable::parse($rawWeek) : CarbonImmutable::today();
        } catch (\Throwable) {
            $anchor = CarbonImmutable::today();
        }

        $weekStart = $anchor->startOfWeek(CarbonImmutable::MONDAY);
        $weekEnd = $weekStart->addDays(6);

        $rawType = $request->query('type', 'semua');
        $type = in_array($rawType, self::TYPES, true) ? $rawType : 'semua';

        $days = $detector->forRange($request->user(), $weekStart, $weekEnd);
        $conflictCount = $days->flatten(1)->filter(fn ($i) => $i['conflicts_with'])->count();

        if ($type !== 'semua') {
            $days = $days->map(fn ($items) => $items->where('type', $type)->values());
        }

        $totalItems = $days->flatten(1)->count();

        return view('calendar', [
            'days'          => $days,
            'weekStart'     => $weekStart,
            'weekEnd'       => $weekEnd,
            'prevWeek'      => $weekStart->subWeek()->toDateString(),
            'nextWeek'      => $weekStart->addWeek()->toDateString(),
            'thisWeek'      => CarbonImmutable::today()->startOfWeek(CarbonImmutable::MONDAY)->toDateString(),
            'type'          => $type,
            'conflictCount' => $conflictCount,
            'totalItems'    => $totalItems,
        ]);
    }
}
