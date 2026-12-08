<?php

namespace App\Console\Commands;

use App\Models\Reminder;
use App\Models\Task;
use Illuminate\Console\Command;

class SendDeadlineReminders extends Command
{
    protected $signature = 'reminders:send';

    protected $description = 'Buat pengingat H-3, H-1, dan H0 untuk tugas yang belum selesai';

    public function handle(): int
    {
        $levels = ['H-3' => 3, 'H-1' => 1, 'H0' => 0];
        $created = 0;

        foreach ($levels as $level => $days) {
            $date = now()->addDays($days)->toDateString();

            $tasks = Task::where('status', '!=', 'selesai')
                ->whereDate('deadline_at', $date)
                ->get();

            foreach ($tasks as $task) {
                $reminder = Reminder::firstOrCreate(
                    ['task_id' => $task->id, 'level' => $level],
                    ['remind_at' => now()]
                );

                if ($reminder->wasRecentlyCreated) {
                    $created++;
                }
            }
        }

        $this->info("Selesai. {$created} pengingat baru dibuat.");

        return self::SUCCESS;
    }
}