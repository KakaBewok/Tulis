<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;

class CommentPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(?User $user): bool
    {
        // Anyone can view comments
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(?User $user, Comment $comment): bool
    {
        // Anyone can view comments
        return true;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Any authenticated user can create comments
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Comment $comment): bool
    {
        // Only the comment author or admin can update
        // Guest comments (user_id is null) cannot be updated
        if (!$comment->user_id) {
            return false;
        }

        return $user->id === $comment->user_id || $this->isAdmin($user);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Comment $comment): bool
    {
        // Comment author can delete their own comment
        if ($comment->user_id && $user->id === $comment->user_id) {
            return true;
        }

        // Post author can moderate (delete) comments on their own posts
        if ($comment->post && $user->id === $comment->post->user_id) {
            return true;
        }

        // Admin can delete any comment
        return $this->isAdmin($user);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Comment $comment): bool
    {
        // Comment author can restore their own comment
        if ($comment->user_id && $user->id === $comment->user_id) {
            return true;
        }

        // Post author can restore comments on their own posts
        if ($comment->post && $user->id === $comment->post->user_id) {
            return true;
        }

        // Admin can restore any comment
        return $this->isAdmin($user);
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Comment $comment): bool
    {
        // Only admin can force delete
        return $this->isAdmin($user);
    }

    /**
     * Check if the user is an admin.
     */
    protected function isAdmin(User $user): bool
    {
        // Assuming you have an is_admin field on the users table
        // Adjust this based on your actual admin detection logic
        return $user->is_admin ?? false;
    }
}
