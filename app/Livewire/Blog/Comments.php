<?php

namespace App\Livewire\Blog;

use App\Models\Post;
use App\Models\Comment;
use Livewire\Component;
use Illuminate\Support\Facades\Gate;

class Comments extends Component
{
    public Post $post;
    public string $newCommentContent = '';
    public ?int $replyTo = null;
    public string $replyContent = '';
    public ?int $confirmingDelete = null;

    protected $rules = [
        'newCommentContent' => 'required|string|max:1000',
        'replyContent' => 'required|string|max:1000',
    ];

    public function mount(Post $post)
    {
        $this->post = $post;
    }

    public function addComment()
    {
        $this->validate(['newCommentContent' => 'required|string|max:1000']);

        $comment = $this->post->comments()->create([
            'content' => $this->newCommentContent,
            'user_id' => auth()->id(),
            'guest_identifier' => auth()->check() ? null : request()->ip(),
        ]);

        $this->newCommentContent = '';
        session()->flash('message', 'Comment added!');
    }

    public function setReplyTo($commentId)
    {
        $this->replyTo = $commentId;
        $this->replyContent = '';
    }

    public function addReply($parentId)
    {
        $this->validate(['replyContent' => 'required|string|max:1000']);

        $this->post->comments()->create([
            'content' => $this->replyContent,
            'parent_id' => $parentId,
            'user_id' => auth()->id(),
            'guest_identifier' => auth()->check() ? null : request()->ip(),
        ]);

        $this->replyContent = '';
        $this->replyTo = null;
        session()->flash('message', 'Reply added!');
    }

    public function toggleCommentLike($commentId)
    {
        $comment = Comment::findOrFail($commentId);
        $user = auth()->user();
        $guestIdentifier = request()->ip();

        $like = $comment->likes()
            ->where(function ($query) use ($user, $guestIdentifier) {
                if ($user) {
                    $query->where('user_id', $user->id);
                } else {
                    $query->where('guest_identifier', $guestIdentifier);
                }
            })
            ->first();

        if ($like) {
            $like->delete();
        } else {
            $comment->likes()->create([
                'user_id' => $user?->id,
                'guest_identifier' => $user ? null : $guestIdentifier,
            ]);
        }
    }

    public function deleteComment($commentId)
    {
        // Show confirmation modal instead of immediate delete
        $this->confirmingDelete = $commentId;
    }

    public function confirmDelete()
    {
        if (!$this->confirmingDelete) {
            return;
        }

        $comment = Comment::findOrFail($this->confirmingDelete);

        if (Gate::allows('delete', $comment)) {
            $comment->delete();
            session()->flash('message', 'Comment deleted.');
        } else {
            session()->flash('error', 'Unauthorized.');
        }

        $this->confirmingDelete = null;
    }

    public function render()
    {
        $comments = $this->post->comments()
            ->topLevel()
            ->with(['user', 'replies.user', 'replies.replies'])
            ->latest()
            ->get();

        return view('livewire.blog.comments', [
            'comments' => $comments,
        ]);
    }
}
