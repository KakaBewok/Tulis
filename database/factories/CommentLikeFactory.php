<?php

namespace Database\Factories;

use App\Models\Comment;
use App\Models\CommentLike;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CommentLike>
 */
class CommentLikeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $isAuthenticated = fake()->boolean(70); // 70% authenticated, 30% guest

        return [
            'comment_id' => Comment::factory(),
            'user_id' => $isAuthenticated ? User::factory() : null,
            'guest_identifier' => !$isAuthenticated ? fake()->ipv4() : null,
        ];
    }

    /**
     * Indicate that the like is from an authenticated user.
     */
    public function authenticated(): static
    {
        return $this->state(fn (array $attributes) => [
            'user_id' => User::factory(),
            'guest_identifier' => null,
        ]);
    }

    /**
     * Indicate that the like is from a guest.
     */
    public function guest(): static
    {
        return $this->state(fn (array $attributes) => [
            'user_id' => null,
            'guest_identifier' => fake()->ipv4(),
        ]);
    }
}
