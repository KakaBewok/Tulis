<div>
    
    <!-- ========================================
         SUCCESS / ERROR MESSAGES
         ======================================== -->
    @if (session()->has('message'))
        <div class="nb-card nb-card-yellow" style="margin-bottom: 2rem; padding: 1rem 2rem;">
            <p style="font-weight: 900; text-transform: uppercase; margin: 0;">
                ✓ {{ session('message') }}
            </p>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="nb-card" style="margin-bottom: 2rem; padding: 1rem 2rem; background-color: #FF6B6B;">
            <p style="font-weight: 900; text-transform: uppercase; margin: 0; color: #FFF;">
                ✗ {{ session('error') }}
            </p>
        </div>
    @endif

    <!-- ========================================
         ADD NEW COMMENT FORM
         ======================================== -->
    <!-- ========================================
         ADD NEW COMMENT FORM
         ======================================== -->
    <div class="nb-card nb-card-yellow" style="margin-bottom: 2rem; padding: 1.5rem;">
        <h4 class="nb-title-medium" style="margin-bottom: 1rem; font-size: 1.25rem;">Leave a Comment</h4>
        
        <div style="margin-bottom: 0.75rem;">
            <textarea 
                wire:model="newCommentContent" 
                placeholder="What's on your mind? (Guests welcome!)"
                class="nb-input"
                style="min-height: 100px; resize: vertical; padding: 0.75rem; font-size: 0.875rem;"
            ></textarea>
        </div>
        
        @error('newCommentContent') 
            <p style="color: #D32F2F; font-weight: 700; font-size: 0.75rem; margin-bottom: 0.75rem;">{{ $message }}</p>
        @enderror
        
        <div style="text-align: right;">
            <button wire:click="addComment" class="nb-button nb-button-black" style="padding: 0.5rem 1.5rem; font-size: 0.875rem;">
                Post Comment
            </button>
        </div>
    </div>

    <!-- ========================================
         COMMENT LIST - COLLAPSIBLE
         ======================================== -->
    <div x-data="{ showComments: true }">
        <!-- Toggle All Comments -->
        @if($comments->count() > 0)
            <div style="margin-bottom: 1.5rem;">
                <button 
                    @click="showComments = !showComments"
                    class="nb-button nb-button-small nb-button-white"
                    style="width: 100%;"
                >
                    <span x-text="showComments ? '▼ Hide All Comments' : '▶ Show All Comments'"></span>
                </button>
            </div>
        @endif

        <div x-show="showComments" x-transition style="display: flex; flex-direction: column; gap: 2rem;">
            @forelse($comments as $comment)
                @include('livewire.blog.comment-item', ['comment' => $comment, 'depth' => 0])
            @empty
                <div class="nb-card" style="text-align: center; padding: 4rem 2rem; border-style: dashed;">
                    <p style="font-weight: 900; text-transform: uppercase; font-size: 1.25rem; opacity: 0.5;">
                        No comments yet. Be the first!
                    </p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- ========================================
         DELETE CONFIRMATION MODAL
         ======================================== -->
    @if($confirmingDelete)
        <div 
            style="
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.7);
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 1000;
            "
            x-data
            x-on:keydown.escape.window="$wire.set('confirmingDelete', null)"
        >
            <div class="nb-card" style="max-width: 400px; width: 90%; text-align: center;">
                <h3 class="nb-title-medium" style="margin-bottom: 1rem;">Delete Comment?</h3>
                <p style="margin-bottom: 2rem; font-weight: 600;">
                    This action cannot be undone. Are you sure you want to delete this comment?
                </p>
                <div style="display: flex; gap: 1rem; justify-content: center;">
                    <button 
                        wire:click="$set('confirmingDelete', null)" 
                        class="nb-button nb-button-white"
                    >
                        Cancel
                    </button>
                    <button 
                        wire:click="confirmDelete" 
                        class="nb-button"
                        style="background-color: #D32F2F; color: #FFF;"
                    >
                        Delete
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
