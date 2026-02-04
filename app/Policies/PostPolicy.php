<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    /**
     * Determine whether the user can view any models.
     * In Filament: Controls list visibility.
     */
    public function viewAny(User $user): bool
    {
        // All authenticated users can view the posts list
        // Query scoping in Resource handles filtering
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(?User $user, Post $post): bool
    {
        // Published posts can be viewed by anyone
        if ($post->status === 'published') {
            return true;
        }

        // Draft posts: only author or admin
        if ($user) {
            return $user->id === $post->user_id || $user->isAdmin();
        }

        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Any authenticated user can create posts
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Post $post): bool
    {
        // Only the post author or admin can update
        return $user->id === $post->user_id || $user->isAdmin();
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Post $post): bool
    {
        // Only the post author or admin can delete
        return $user->id === $post->user_id || $user->isAdmin();
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Post $post): bool
    {
        // Only the post author or admin can restore
        return $user->id === $post->user_id || $user->isAdmin();
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Post $post): bool
    {
        // Only admin can force delete
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can delete any models (bulk delete).
     */
    public function deleteAny(User $user): bool
    {
        // Only admin can bulk delete
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can restore any models (bulk restore).
     */
    public function restoreAny(User $user): bool
    {
        // Only admin can bulk restore
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can force delete any models (bulk force delete).
     */
    public function forceDeleteAny(User $user): bool
    {
        // Only admin can bulk force delete
        return $user->isAdmin();
    }
}
