<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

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
        $title = fake()->sentence(6);
        $status = fake()->randomElement(['draft', 'published']);
        
        // Generate rich text content with embedded images
        $paragraphs = fake()->paragraphs(5);
        $content = '<div>';
        
        foreach ($paragraphs as $index => $paragraph) {
            $content .= '<p>' . $paragraph . '</p>';
            
            // Add an image after every 2 paragraphs
            if (($index + 1) % 2 === 0) {
                $imageUrl = 'https://picsum.photos/800/400?random=' . fake()->numberBetween(1, 1000);
                $content .= '<img src="' . $imageUrl . '" alt="' . fake()->sentence(3) . '" class="img-fluid my-3" />';
            }
        }
        
        $content .= '</div>';

        return [
            'user_id' => User::factory(),
            'title' => $title,
            'slug' => Str::slug($title),
            'content' => $content,
            'featured_image' => fake()->boolean(70) ? 'https://picsum.photos/1200/630?random=' . fake()->numberBetween(1, 1000) : null,
            'status' => $status,
            'published_at' => $status === 'published' ? fake()->dateTimeBetween('-6 months', 'now') : null,
        ];
    }

    /**
     * Indicate that the post is published.
     */
    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'published',
            'published_at' => fake()->dateTimeBetween('-6 months', 'now'),
        ]);
    }

    /**
     * Indicate that the post is a draft.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'draft',
            'published_at' => null,
        ]);
    }
}
