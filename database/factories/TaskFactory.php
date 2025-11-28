<?php

namespace Database\Factories;

use App\Models\Task;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    protected $model = Task::class;

    public function definition(): array
    {
        return [
            'list_id' => null, // akan diisi manual lewat seeder
            'title' => $this->faker->sentence(),
            'is_done' => false,
        ];
    }
}
