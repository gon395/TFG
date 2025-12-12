<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;


class TaskPolicy
{
    use HandlesAuthorization;

    public function view(User $user, Task $task)
    {
        return $task->user_id === $user->id;
    }

    public function update(User $user, Task $task)
    {
        return $task->user_id === $user->id;
    }

    public function delete(User $user, Task $task)
    {
        return $task->user_id === $user->id;
    }

    // opcional: permitir que el propietario vea todas las acciones
    public function restore(User $user, Task $task) { return $this->update($user, $task); }
    public function forceDelete(User $user, Task $task) { return $this->update($user, $task); }
}
