<?php

namespace Database\Factories;

use App\Models\Hobby;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Hobby>
 */
class HobbyFactory extends Factory
{
    protected $model = Hobby::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement([
                'Membaca', 'Ngoding', 'Main Game', 'Fotografi', 'Traveling',
                'Masak', 'Olahraga', 'Nonton Film', 'Musik', 'Melukis'
            ])
        ];
    }
}
