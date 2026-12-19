<?php

namespace Tests\Unit;

use App\Services\ConflictDetector;
use PHPUnit\Framework\TestCase;

class ConflictDetectorTest extends TestCase
{
    public function test_overlapping_ranges_conflict(): void
    {
        $this->assertTrue(ConflictDetector::overlaps('08:00', '10:00', '09:00', '11:00'));
        $this->assertTrue(ConflictDetector::overlaps('08:00:00', '12:00:00', '09:00', '10:00'));
    }

    public function test_adjacent_ranges_do_not_conflict(): void
    {
        $this->assertFalse(ConflictDetector::overlaps('08:00', '10:00', '10:00', '12:00'));
    }

    public function test_separate_ranges_do_not_conflict(): void
    {
        $this->assertFalse(ConflictDetector::overlaps('08:00', '09:00', '13:00', '14:00'));
    }

    public function test_mark_conflicts_names_the_other_item(): void
    {
        $items = collect([
            ['title' => 'Basis Data', 'start' => '08:00', 'end' => '10:00'],
            ['title' => 'Rapat BEM',  'start' => '09:30', 'end' => '11:00'],
            ['title' => 'Olahraga',   'start' => '15:00', 'end' => '16:00'],
        ]);

        $out = (new ConflictDetector)->markConflicts($items);

        $this->assertSame(['Rapat BEM'], $out[0]['conflicts_with']);
        $this->assertSame(['Basis Data'], $out[1]['conflicts_with']);
        $this->assertSame([], $out[2]['conflicts_with']);
    }
}
