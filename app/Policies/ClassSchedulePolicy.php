<?php

namespace App\Policies;

use App\Models\ClassSchedule;
use App\Models\User;

class ClassSchedulePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, ClassSchedule $classSchedule): bool
    {
        return $user->id === $classSchedule->user_id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, ClassSchedule $classSchedule): bool
    {
        return $user->id === $classSchedule->user_id;
    }

    public function delete(User $user, ClassSchedule $classSchedule): bool
    {
        return $user->id === $classSchedule->user_id;
    }
}