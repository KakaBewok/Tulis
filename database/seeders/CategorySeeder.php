<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Idempotent: Uses firstOrCreate to prevent duplicates on re-seeding.
     */
    public function run(): void
    {
        $categories = [
            'Tech',
            'Sport',
            'Love',
            'Cook',
        ];

        foreach ($categories as $name) {
            Category::firstOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'slug' => Str::slug($name),
                ]
            );
        }

        $this->command->info('Categories seeded: ' . implode(', ', $categories));
    }
}
