<?php

namespace Database\Seeders;

use App\Models\Community;
use App\Models\Hobby;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        $users = User::factory()->count(5)->create([
            'password' => Hash::make('password')
        ]);

        foreach ($users as $user){
            UserProfile::create([
                'user_id' => $user->id,
                'bio' => fake()->sentence(),
                'number_phone' => fake()->numberBetween(800000000, 899999999)
            ]);

            Hobby::factory()->count(fake()->numberBetween(1,3))->create([
                'user_id' => $user->id
            ]);
        }

        $communities = Community::factory()->count(5)->create();

        foreach ($users as $user){
            $selectedCommunities = $communities->random(fake()->numberBetween(0,3))->pluck('id');
            $user->communities()->attach($selectedCommunities);
        }
    }
}
