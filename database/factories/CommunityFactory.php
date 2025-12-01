<?php

namespace Database\Factories;

use App\Models\Community;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Community>
 */
class CommunityFactory extends Factory
{
    protected $model = Community::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->randomElement([
        'Komunitas Fotografi Indo',
        'Ngoding Bareng',
        'Gamers United',
        'Pecinta Buku',
        'Cooking Club',
        'Traveler Nusantara',
        'Musik Indie',
        'Fitness Enthusiast'
        ]);

        return [
            'name' => $name,
            'slug' => Str::slug($name)
        ];
    }
}
