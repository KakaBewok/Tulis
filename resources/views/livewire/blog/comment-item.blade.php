<div 
    style="{{ $depth > 0 ? 'margin-left: 2rem; padding-left: 1.5rem; border-left: 4px solid #FFD600;' : '' }}"
    x-data="{ showReplies: true, animateLike: false }"
>
    
    <!-- Comment Card -->
    <div class="nb-card" style="margin-bottom: 0.75rem; padding: 1rem;">
        
        <!-- Header -->
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.75rem;">
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <div style="width: 32px; height: 32px; background: #000; color: #FFF; display: flex; align-items: center; justify-content: center; font-weight: 900; border: 2px solid #000; font-size: 0.75rem;">
                    {{ strtoupper(substr($comment->user ? $comment->user->name : 'G', 0, 1)) }}
                </div>
                <div>
                    <div style="font-weight: 900; text-transform: uppercase; font-size: 0.75rem;">
                        {{ $comment->user ? $comment->user->name : 'Guest User' }}
                    </div>
                    <div style="font-size: 0.65rem; text-transform: uppercase; opacity: 0.5;">
                        {{ $comment->created_at->diffForHumans() }}
                    </div>
                </div>
            </div>

            @can('delete', $comment)
                <button 
                    wire:click="deleteComment({{ $comment->id }})" 
                    style="background: none; border: 1px solid #D32F2F; color: #D32F2F; font-weight: 900; text-transform: uppercase; font-size: 0.65rem; cursor: pointer; padding: 0.1rem 0.4rem;"
                >
                    Delete
                </button>
            @endcan
        </div>

        <!-- Content -->
        <p style="font-size: 0.875rem; line-height: 1.5; margin-bottom: 0.75rem; padding-bottom: 0.75rem; border-bottom: 1px solid #E0E0E0;">
            {{ $comment->content }}
        </p>

        <!-- Actions -->
        <div style="display: flex; gap: 1rem; align-items: center;">
            <!-- Like Button with Animation -->
            <button 
                wire:click="toggleCommentLike({{ $comment->id }})" 
                @click="animateLike = true; setTimeout(() => animateLike = false, 300)"
                style="background: none; border: none; display: flex; align-items: center; gap: 0.25rem; cursor: pointer; font-weight: 900; font-size: 0.75rem; transition: transform 0.2s ease;"
                :style="animateLike ? 'transform: scale(1.2);' : ''"
            >
                <svg 
                    xmlns="http://www.w3.org/2000/svg" 
                    style="width: 14px; height: 14px; transition: transform 0.2s ease;" 
                    :style="animateLike ? 'transform: scale(1.3);' : ''"
                    fill="{{ $comment->isLikedBy(auth()->user(), request()->ip()) ? '#FFD600' : 'none' }}" 
                    viewBox="0 0 24 24" 
                    stroke="currentColor" 
                    stroke-width="2"
                >
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                </svg>
                {{ $comment->likes()->count() }}
            </button>

            <!-- Reply Button -->
            <button 
                wire:click="setReplyTo({{ $comment->id }})" 
                style="background: none; border: none; font-weight: 900; text-transform: uppercase; font-size: 0.65rem; cursor: pointer; letter-spacing: 0.05em;"
            >
                Reply
            </button>

            <!-- Toggle Replies (if has replies) -->
            @if($comment->replies->count() > 0)
                <button 
                    @click="showReplies = !showReplies"
                    style="background: none; border: none; font-weight: 900; text-transform: uppercase; font-size: 0.65rem; cursor: pointer; letter-spacing: 0.05em; color: #666;"
                >
                    <span x-text="showReplies ? '▼ Hide Replies ({{ $comment->replies->count() }})' : '▶ Show Replies ({{ $comment->replies->count() }})'"></span>
                </button>
            @endif
        </div>

        <!-- Reply Form -->
        @if($replyTo === $comment->id)
            <div style="margin-top: 1rem; padding: 1rem; background: #F5F5F5; border: 2px solid #000;">
                <div style="margin-bottom: 0.75rem;">
                    <textarea 
                        wire:model="replyContent" 
                        placeholder="Write a reply..."
                        class="nb-input"
                        style="min-height: 60px; font-size: 0.875rem; padding: 0.5rem;"
                    ></textarea>
                </div>
                @error('replyContent') 
                    <p style="color: #D32F2F; font-weight: 700; font-size: 0.75rem; margin-bottom: 0.5rem;">{{ $message }}</p>
                @enderror
                
                <div style="display: flex; justify-content: flex-end; gap: 0.5rem;">
                    <button wire:click="$set('replyTo', null)" class="nb-button nb-button-small nb-button-white" style="font-size: 0.75rem; padding: 0.25rem 0.75rem;">
                        Cancel
                    </button>
                    <button wire:click="addReply({{ $comment->id }})" class="nb-button nb-button-small" style="font-size: 0.75rem; padding: 0.25rem 0.75rem;">
                        Post Reply
                    </button>
                </div>
            </div>
        @endif
    </div>

    <!-- Recursive Replies - Collapsible -->
    @if($comment->replies->count() > 0)
        <div x-show="showReplies" x-transition style="margin-top: 1rem;">
            @foreach($comment->replies as $reply)
                @include('livewire.blog.comment-item', ['comment' => $reply, 'depth' => $depth + 1])
            @endforeach
        </div>
    @endif
</div>
