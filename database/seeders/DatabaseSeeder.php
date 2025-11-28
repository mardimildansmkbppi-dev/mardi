<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ListTodo;
use App\Models\Task;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Membuat user contoh
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Membuat ListTodo + Task sesuai flowchart
        ListTodo::factory()
            ->create([
                'name' => 'Personal',
            ])
            ->each(function ($list) {

                // Tambahkan beberapa task
                Task::factory()->createMany([
                    [
                        'title' => 'Buy groceries',
                        'is_done' => false
                    ],
                    [
                        'title' => 'Read book',
                        'is_done' => true
                    ],
                ]);
            });
    }
}
