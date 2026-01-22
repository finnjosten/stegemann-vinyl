<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MenuItem>
 */
class MenuItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'menu_id' => null,
            'parent_id' => null,
            'page_id' => null,
            'title' => fake()->word(),
            'url' => '#',
            'order' => 1,
            'visibility' => 'all',
            'admin_only' => false,
        ];
    }
}
