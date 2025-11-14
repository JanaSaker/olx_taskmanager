<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class TasksPerUser extends Command
{
    protected $signature = 'tasks:count';

    protected $description = 'List the number of tasks created by each user';

    public function handle()
    {
        $this->info("📌 Task Count Per User\n");

        $users = User::withCount('tasks')->get();

        if ($users->isEmpty()) {
            $this->warn("No users found.");
            return Command::SUCCESS;
        }

        foreach ($users as $user) {
            $this->line("👤 {$user->name} (ID: {$user->id}) — {$user->tasks_count} tasks");
        }

        return Command::SUCCESS;
    }
}
