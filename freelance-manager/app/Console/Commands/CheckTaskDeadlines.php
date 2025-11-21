<?php

namespace App\Console\Commands;

use App\Models\Task;
use App\Mail\TaskDeadlineReminder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class CheckTaskDeadlines extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tasks:check-deadlines';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check task deadlines and send email reminders (24h and 5h before deadline)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $now = Carbon::now();
        $sent24h = 0;
        $sent5h = 0;

        // Check for tasks with deadline in 24 hours (between 23.5 and 24.5 hours from now)
        $twentyFourHoursFromNow = $now->copy()->addHours(24);
        $tasks24h = Task::whereNotNull('deadline')
            ->whereIn('status', ['pending', 'unpaid']) // Pending or unpaid tasks (not yet paid)
            ->where('notification_24h_sent', false)
            ->whereBetween('deadline', [
                $twentyFourHoursFromNow->copy()->subMinutes(30),
                $twentyFourHoursFromNow->copy()->addMinutes(30)
            ])
            ->with('user')
            ->get();

        foreach ($tasks24h as $task) {
            try {
                Mail::to($task->user->email)->send(new TaskDeadlineReminder($task, 24));
                $task->update(['notification_24h_sent' => true]);
                $sent24h++;
                $this->info("Sent 24h reminder for task #{$task->id} to {$task->user->email}");
            } catch (\Exception $e) {
                $this->error("Failed to send 24h reminder for task #{$task->id}: " . $e->getMessage());
            }
        }

        // Check for tasks with deadline in 5 hours (between 4.5 and 5.5 hours from now)
        $fiveHoursFromNow = $now->copy()->addHours(5);
        $tasks5h = Task::whereNotNull('deadline')
            ->whereIn('status', ['pending', 'unpaid']) // Pending or unpaid tasks (not yet paid)
            ->where('notification_5h_sent', false)
            ->whereBetween('deadline', [
                $fiveHoursFromNow->copy()->subMinutes(30),
                $fiveHoursFromNow->copy()->addMinutes(30)
            ])
            ->with('user')
            ->get();

        foreach ($tasks5h as $task) {
            try {
                Mail::to($task->user->email)->send(new TaskDeadlineReminder($task, 5));
                $task->update(['notification_5h_sent' => true]);
                $sent5h++;
                $this->info("Sent 5h reminder for task #{$task->id} to {$task->user->email}");
            } catch (\Exception $e) {
                $this->error("Failed to send 5h reminder for task #{$task->id}: " . $e->getMessage());
            }
        }

        $this->info("Deadline check completed. Sent {$sent24h} 24h reminders and {$sent5h} 5h reminders.");
        
        return Command::SUCCESS;
    }
}
