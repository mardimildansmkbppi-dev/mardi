<?php

namespace Database\Factories;

use App\Models\ListTodo;
use Illuminate\Database\Eloquent\Factories\Factory;

class ListTodoFactory extends Factory
{
    protected $model = ListTodo::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->word(),
        ];
    }
}
