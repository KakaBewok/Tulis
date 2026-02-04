<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed categories first
        $this->call(CategorySeeder::class);
        $categories = \App\Models\Category::all();

        // Create users
        $admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'is_admin' => true, // Assuming you'll add this field
        ]);

        $regularUsers = User::factory(9)->create();
        $allUsers = $regularUsers->push($admin);

        // Create posts (mix of published and draft)
        $posts = collect();
        
        foreach ($allUsers as $user) {
            // Each user creates 3-7 posts
            $userPosts = \App\Models\Post::factory(rand(3, 7))
                ->create([
                    'user_id' => $user->id,
                    'category_id' => $categories->isNotEmpty() ? $categories->random()->id : null,
                    'status' => rand(1, 10) > 3 ? 'published' : 'draft', // 70% published
                ]);
            
            $posts = $posts->merge($userPosts);
        }

        // Create comments (mix of top-level and nested)
        $comments = collect();
        
        foreach ($posts as $post) {
            // Each post gets 2-8 top-level comments
            $topLevelComments = \App\Models\Comment::factory(rand(2, 8))
                ->create([
                    'post_id' => $post->id,
                    'user_id' => rand(1, 10) > 2 ? $allUsers->random()->id : null, // 80% authenticated
                ]);
            
            $comments = $comments->merge($topLevelComments);
            
            // Add nested replies (1-3 levels deep)
            foreach ($topLevelComments as $topComment) {
                if (rand(1, 10) > 4) { // 60% chance of having replies
                    $replies = \App\Models\Comment::factory(rand(1, 3))
                        ->create([
                            'post_id' => $post->id,
                            'parent_id' => $topComment->id,
                            'user_id' => rand(1, 10) > 2 ? $allUsers->random()->id : null,
                        ]);
                    
                    $comments = $comments->merge($replies);
                    
                    // Add second-level replies
                    foreach ($replies as $reply) {
                        if (rand(1, 10) > 7) { // 30% chance of nested reply
                            $nestedReply = \App\Models\Comment::factory(rand(1, 2))
                                ->create([
                                    'post_id' => $post->id,
                                    'parent_id' => $reply->id,
                                    'user_id' => rand(1, 10) > 2 ? $allUsers->random()->id : null,
                                ]);
                            
                            $comments = $comments->merge($nestedReply);
                        }
                    }
                }
            }
        }

        // Create post likes (mix of authenticated and guest)
        foreach ($posts as $post) {
            $likeCount = rand(5, 30);
            
            for ($i = 0; $i < $likeCount; $i++) {
                $isAuthenticated = rand(1, 10) > 3; // 70% authenticated
                
                try {
                    \App\Models\PostLike::create([
                        'post_id' => $post->id,
                        'user_id' => $isAuthenticated ? $allUsers->random()->id : null,
                        'guest_identifier' => !$isAuthenticated ? fake()->ipv4() : null,
                    ]);
                } catch (\Exception $e) {
                    // Skip duplicate likes
                    continue;
                }
            }
        }

        // Create comment likes (mix of authenticated and guest)
        foreach ($comments as $comment) {
            $likeCount = rand(0, 10);
            
            for ($i = 0; $i < $likeCount; $i++) {
                $isAuthenticated = rand(1, 10) > 3; // 70% authenticated
                
                try {
                    \App\Models\CommentLike::create([
                        'comment_id' => $comment->id,
                        'user_id' => $isAuthenticated ? $allUsers->random()->id : null,
                        'guest_identifier' => !$isAuthenticated ? fake()->ipv4() : null,
                    ]);
                } catch (\Exception $e) {
                    // Skip duplicate likes
                    continue;
                }
            }
        }

        $this->command->info('Database seeded successfully!');
        $this->command->info('Created: ' . $allUsers->count() . ' users');
        $this->command->info('Created: ' . $posts->count() . ' posts');
        $this->command->info('Created: ' . $comments->count() . ' comments');
    }
}
