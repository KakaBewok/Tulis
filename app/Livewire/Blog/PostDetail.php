<?php

namespace App\Livewire\Blog;

use App\Models\Post;
use Livewire\Component;
use Livewire\Attributes\Layout;

class PostDetail extends Component
{
    public Post $post;

    public function mount($slug)
    {
        $this->post = Post::published()
            ->with(['user', 'category'])
            ->where('slug', $slug)
            ->firstOrFail();
    }

    #[Layout('layouts.blog')]
    public function render()
    {
        return view('livewire.blog.post-detail');
    }
}
