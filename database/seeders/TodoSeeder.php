<?php

namespace Database\Seeders;

use App\Models\Todo;
use App\Models\User;
use Illuminate\Database\Seeder;

class TodoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first();

        if (!$user) {
            $user = User::create([
                'name' => 'Demo User',
                'email' => 'demo@example.com',
                'password' => bcrypt('password'),
            ]);
        }

        Todo::create([
            'user_id' => $user->id,
            'title' => 'Learn Laravel',
            'description' => 'Learn Laravel Todo App development',
            'completed' => false,
            'due_date' => now()->addDays(3),
        ]);

        Todo::create([
            'user_id' => $user->id,
            'title' => 'Complete Project',
            'description' => 'Complete Laravel Todo App task',
            'completed' => true,
            'due_date' => now()->addDays(7),
        ]);

        Todo::create([
            'user_id' => $user->id,
            'title' => 'Test Todo App',
            'description' => 'Test create, edit, delete and filtering',
            'completed' => false,
            'due_date' => now()->addDays(5),
        ]);
    }
}