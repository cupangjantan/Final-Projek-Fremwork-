<?php

namespace App\Services;

use Carbon\CarbonInterface;

/**
 * Satu kegiatan yang sudah dinormalisasi menjadi interval waktu konkret.
 * Semua sumber (kuliah, agenda, blok tugas) diubah ke bentuk ini.
 */
final class Activity
{
    public const CLASS_SESSION = 'class';
    public const EVENT = 'event';
    public const TASK = 'task';

    public function __construct(
        public readonly string $type,
        public readonly int|string $id,
        public readonly string $title,
        public readonly CarbonInterface $start,
        public readonly CarbonInterface $end,
    ) {
    }

    public function key(): string
    {
        return "{$this->type}:{$this->id}";
    }

    public function label(): string
    {
        return match ($this->type) {
            self::CLASS_SESSION => 'Kuliah',
            self::EVENT => 'Agenda',
            self::TASK => 'Pengerjaan tugas',
            default => $this->type,
        };
    }
}
