<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Activity;
use App\Models\ActivityUpdate;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create user
        $user = User::create([
            'name' => 'Support User',
            'email' => 'support@npontu.com',
            'password' => Hash::make('password'),
            'role' => 'support',
        ]);

        // Get today's date in proper format
        $today = Carbon::today()->format('Y-m-d');
        
        // Sample activities
        $activities = [
            [
                'title' => 'Daily SMS count in comparison to SMS count from logs',
                'description' => 'Compare actual SMS count with log records and investigate any discrepancies',
                'activity_date' => $today,
            ],
            [
                'title' => 'Server performance monitoring',
                'description' => 'Check server CPU, memory, and disk usage for optimal performance',
                'activity_date' => $today,
            ],
            [
                'title' => 'Database backup verification',
                'description' => 'Verify successful completion of nightly backups and test restoration process',
                'activity_date' => $today,
            ],
            [
                'title' => 'API endpoint status check',
                'description' => 'Monitor all critical API endpoints for response time and availability',
                'activity_date' => $today,
            ],
            [
                'title' => 'Error log analysis',
                'description' => 'Review application error logs and resolve critical issues',
                'activity_date' => Carbon::yesterday()->format('Y-m-d'),
            ],
        ];

        foreach ($activities as $activityData) {
            $activity = Activity::create($activityData);
            
            
            ActivityUpdate::create([
                'activity_id' => $activity->id,
                'user_id' => $user->id,
                'status' => 'pending',
                'remarks' => 'Activity created and awaiting update',
                'updated_at' => now(),
            ]);

          
            if (rand(0, 1)) {
                ActivityUpdate::create([
                    'activity_id' => $activity->id,
                    'user_id' => $user->id,
                    'status' => 'done',
                    'remarks' => 'Completed successfully',
                    'updated_at' => now()->addMinutes(rand(30, 120)),
                ]);
            }
        }

        $this->command->info('Database seeded successfully!');
        $this->command->info('Login with: support@npontu.com / password');
    }
}