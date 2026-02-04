<div class="nb-container-narrow" style="max-width: 1000px;">
    
    <!-- ========================================
         BACK BUTTON
         ======================================== -->
    <div style="margin-bottom: 2rem;">
        <a href="{{ route('blog.index') }}" class="nb-button nb-button-white nb-button-small">
            ← Back to Feed
        </a>
    </div>

    <!-- ========================================
         POST HEADER
         ======================================== -->
    <header style="margin-bottom: 3rem;">
        <h1 class="nb-title-mega" style="margin-bottom: 2rem;">
            {{ $post->title }}
        </h1>
        
        <!-- Meta Bar -->
        <div class="nb-card" style="display: flex; flex-wrap: wrap; gap: 2rem; align-items: center; padding: 1.5rem 2rem; background: #000; color: #FFF;">
            <!-- Author -->
            <div style="display: flex; align-items: center; gap: 0.75rem;">
                <div style="width: 50px; height: 50px; background: #FFD600; color: #000; display: flex; align-items: center; justify-content: center; font-weight: 900; font-size: 1.25rem; border: 3px solid #FFF;">
                    {{ strtoupper(substr($post->user->name, 0, 1)) }}
                </div>
                <div>
                    <div style="font-weight: 900; text-transform: uppercase;">{{ $post->user->name }}</div>
                    <div style="font-size: 0.75rem; opacity: 0.7;">Author</div>
                </div>
            </div>

            <!-- Divider -->
            <div style="width: 4px; height: 40px; background: #FFD600;"></div>

            <!-- Date -->
            <div>
                <div style="font-weight: 900; text-transform: uppercase;">{{ $post->published_at->format('M d, Y') }}</div>
                <div style="font-size: 0.75rem; opacity: 0.7;">Published</div>
            </div>

            <!-- Category (if exists) -->
            @if($post->category)
                <!-- Divider -->
                <div style="width: 4px; height: 40px; background: #FFD600;"></div>

                <a href="{{ route('blog.index', ['category' => $post->category->slug]) }}" style="text-decoration: none;">
                    <div style="background: #FFD600; color: #000; padding: 0.5rem 1rem; border: 3px solid #FFF; font-weight: 900; text-transform: uppercase; font-size: 0.875rem;">
                        {{ $post->category->name }}
                    </div>
                </a>
            @endif

            <!-- Divider -->
            <div style="width: 4px; height: 40px; background: #FFD600;"></div>

            <!-- Likes -->
            <livewire:blog.post-like :post="$post" />
        </div>
    </header>

    <!-- ========================================
         FEATURED IMAGE
         ======================================== -->
    @if($post->featured_image)
        <div class="nb-card" style="padding: 0; overflow: hidden; margin-bottom: 3rem;">
            <img src="{{ Storage::url($post->featured_image) }}" 
                 alt="{{ $post->title }}" 
                 style="width: 100%; display: block;">
        </div>
    @endif

    <!-- ========================================
         POST CONTENT
         ======================================== -->
    <article class="nb-section-boxed" style="margin-bottom: 3rem; padding: 2rem;">
        <div class="nb-prose">
            {!! $post->content !!}
        </div>
    </article>

    <!-- ========================================
         SHARE SECTION
         ======================================== -->
    <div class="nb-card nb-card-yellow" style="margin-bottom: 3rem;">
        <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 2rem;">
            <div>
                <h3 class="nb-title-medium" style="margin-bottom: 0.5rem;">Share This Post</h3>
                <p style="font-weight: 700; text-transform: uppercase; font-size: 0.875rem; letter-spacing: 0.1em;">
                    Spread the word. Don't let this flop.
                </p>
            </div>
            <livewire:blog.share-buttons :url="request()->url()" :title="$post->title" />
        </div>
    </div>

    <!-- ========================================
         COMMENTS SECTION
         ======================================== -->
    <section>
        <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 2rem; border-bottom: 4px solid #000; padding-bottom: 1rem;">
            <h3 class="nb-title-medium" style="margin: 0;">Discussion</h3>
            <span class="nb-tag">{{ $post->comments()->count() }} Comments</span>
        </div>
        
        <livewire:blog.comments :post="$post" />
    </section>

</div>
