<?php

namespace App\Livewire\Blog;

use App\Models\Post;
use App\Models\Category;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;

class PostIndex extends Component
{
    use WithPagination;

    #[Url]
    public ?string $category = null;

    #[Layout('layouts.blog')]
    public function render()
    {
        $query = Post::published()
            ->with(['user', 'category'])
            ->withCount(['likes', 'comments'])
            ->latest('published_at');

        // Filter by category if selected
        if ($this->category) {
            $query->whereHas('category', function ($q) {
                $q->where('slug', $this->category);
            });
        }

        $posts = $query->paginate(6);
        $categories = Category::withCount('posts')->orderBy('name')->get();

        return view('livewire.blog.post-index', [
            'posts' => $posts,
            'categories' => $categories,
            'activeCategory' => $this->category,
        ]);
    }

    public function filterByCategory(?string $slug)
    {
        $this->category = $slug;
        $this->resetPage();
    }

    public function clearFilter()
    {
        $this->category = null;
        $this->resetPage();
    }
}
