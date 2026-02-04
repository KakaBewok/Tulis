<?php

namespace App\Livewire\Blog;

use App\Models\Post;
use Livewire\Component;

class PostLike extends Component
{
    public Post $post;
    public bool $isLiked = false;
    public int $likesCount = 0;

    public function mount(Post $post)
    {
        $this->post = $post;
        $this->likesCount = $post->likes()->count();
        $this->isLiked = $post->isLikedBy(auth()->user(), request()->ip());
    }

    public function toggleLike()
    {
        $guestIdentifier = request()->ip();
        $user = auth()->user();

        if ($this->isLiked) {
            $this->post->likes()
                ->where(function ($query) use ($user, $guestIdentifier) {
                    if ($user) {
                        $query->where('user_id', $user->id);
                    } else {
                        $query->where('guest_identifier', $guestIdentifier);
                    }
                })
                ->delete();
            $this->isLiked = false;
            $this->likesCount--;
        } else {
            $this->post->likes()->create([
                'user_id' => $user?->id,
                'guest_identifier' => $user ? null : $guestIdentifier,
            ]);
            $this->isLiked = true;
            $this->likesCount++;
        }
    }

    public function render()
    {
        return view('livewire.blog.post-like');
    }
}
