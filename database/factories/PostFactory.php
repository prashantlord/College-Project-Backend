<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => $this->users(),
            'message' => $this->faker->sentence(),
            'category' => $this->faker->word(),
            'post_image' => null,
        ];
    }

    public function users()
    {
        $user = User::factory()->create();
        $user->assignRole('user');

        return $user->id;
    }
}
