<?php

namespace App\Console\Commands;

use App\Jobs\SendInactiveUserReminder;
use App\Models\User;
use Illuminate\Console\Command;

class RemindInactiveUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:remind-inactive-users';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $days = config('settings.inactivity_days');
        $threshold = now()->subDays($days);

        $inactiveUsers = User::where('last_login_at', '<=', $threshold)
            ->where(function ($query) {
                $query->whereNull('last_reminded_at')
                      ->orWhereDate('last_reminded_at', '<', today());
            })
            ->get();

        foreach ($inactiveUsers as $user) {
            SendInactiveUserReminder::dispatch($user);
        }
    }
}
