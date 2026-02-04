<div class="nb-container" style="padding: 0 0.75rem;">
    
    <style>
    /* ========================================
       PRECISE BENTO GRID - NO GAPS
       ======================================== */
    .bento-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        grid-auto-rows: 180px;
        gap: 0.5rem;
    }

    @media (min-width: 768px) {
        .bento-grid {
            grid-template-columns: repeat(3, 1fr);
            grid-auto-rows: 200px;
            gap: 0.75rem;
        }
    }

    /* Precise Card Sizes - 3 column grid */
    .bento-featured {
        grid-column: span 2;
        grid-row: span 2;
    }

    .bento-standard {
        grid-column: span 1;
        grid-row: span 1;
    }

    .bento-wide {
        grid-column: span 2;
        grid-row: span 1;
    }

    /* Mobile: 2 column grid */
    @media (max-width: 767px) {
        .bento-featured {
            grid-column: span 2;
            grid-row: span 2;
        }
        .bento-wide {
            grid-column: span 2;
            grid-row: span 1;
        }
        .bento-standard {
            grid-column: span 1;
            grid-row: span 1;
        }
    }

    /* ========================================
       BENTO CARD - TIGHT & PRECISE
       ======================================== */
    .bento-card {
        position: relative;
        padding: 0 !important;
        overflow: hidden;
        cursor: pointer;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .bento-card:hover {
        transform: translate(-2px, -2px);
        box-shadow: 10px 10px 0px 0px #000;
    }

    .bento-link {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 1;
    }

    /* ========================================
       BENTO IMAGE - FULL COVERAGE
       ======================================== */
    .bento-image {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
    }

    .bento-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .bento-image-placeholder {
        background: #FFD600;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* ========================================
       BENTO CONTENT - OVERLAY
       ======================================== */
    .bento-content {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 0.75rem;
        background: linear-gradient(to top, rgba(0,0,0,0.95) 0%, rgba(0,0,0,0.7) 50%, transparent 100%);
        color: #FFF;
        z-index: 2;
    }

    .bento-featured .bento-content {
        padding: 1.25rem;
    }

    .bento-title {
        font-size: 0.8rem;
        font-weight: 900;
        text-transform: uppercase;
        line-height: 1.15;
        margin-bottom: 0.35rem;
    }

    .bento-featured .bento-title {
        font-size: 1.1rem;
    }

    .bento-wide .bento-title {
        font-size: 0.9rem;
    }

    .bento-title a {
        color: inherit;
        text-decoration: none;
    }

    /* ========================================
       BENTO STATS
       ======================================== */
    .bento-stats {
        display: flex;
        gap: 0.75rem;
    }

    .bento-stat {
        display: flex;
        align-items: center;
        gap: 0.2rem;
        font-weight: 900;
        font-size: 0.7rem;
        z-index: 3;
        position: relative;
    }

    .bento-stat svg {
        width: 14px;
        height: 14px;
    }

    .bento-featured .bento-stat {
        font-size: 0.8rem;
    }

    .bento-featured .bento-stat svg {
        width: 16px;
        height: 16px;
    }

    /* ========================================
       LIKE ANIMATION - SUBTLE SCALE
       ======================================== */
    .like-btn {
        cursor: pointer;
        transition: transform 0.15s ease;
    }

    .like-btn:hover {
        transform: scale(1.08);
    }

    .like-btn:active {
        transform: scale(1.05);
    }

    .like-btn.liked svg {
        fill: #FFD600;
    }

    .like-btn svg {
        transition: fill 0.15s ease, transform 0.15s ease;
        fill: none;
    }

    /* Category Badge */
    .category-badge {
        position: absolute;
        top: 0.5rem;
        left: 0.5rem;
        background: #FFD600;
        color: #000;
        font-size: 0.6rem;
        font-weight: 900;
        text-transform: uppercase;
        padding: 0.2rem 0.5rem;
        border: 2px solid #000;
        z-index: 3;
    }

    /* Category Filter */
    .category-filter {
        display: flex;
        gap: 0.35rem;
        flex-wrap: wrap;
        justify-content: center;
        padding: 0.75rem 0;
    }

    .category-btn {
        padding: 0.25rem 0.6rem;
        font-size: 0.65rem;
        font-weight: 700;
        text-transform: uppercase;
        border: 2px solid #000;
        background: #FFF;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .category-btn:hover {
        background: #F0F0F0;
    }

    .category-btn.active {
        background: #000;
        color: #FFF;
    }
    </style>

    <!-- ========================================
         COMPACT HEADER
         ======================================== -->
    <header style="text-align: center; padding: 1.5rem 0; border-bottom: 4px solid #000;">
        <h1 style="font-size: clamp(2rem, 6vw, 4rem); font-weight: 900; text-transform: uppercase; letter-spacing: -0.03em; margin-bottom: 0.25rem;">
            TULIS
        </h1>
        <p style="font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; font-size: 0.7rem; opacity: 0.7;">
            Write. Share. Connect.
        </p>
    </header>

    <!-- ========================================
         CATEGORY FILTER
         ======================================== -->
    @if($categories->count() > 0)
        <div class="category-filter">
            <button 
                wire:click="clearFilter" 
                class="category-btn {{ !$activeCategory ? 'active' : '' }}"
            >
                All
            </button>
            @foreach($categories as $cat)
                <button 
                    wire:click="filterByCategory('{{ $cat->slug }}')" 
                    class="category-btn {{ $activeCategory === $cat->slug ? 'active' : '' }}"
                >
                    {{ $cat->name }} ({{ $cat->posts_count }})
                </button>
            @endforeach
        </div>
    @endif

    <!-- ========================================
         BENTO GRID - PRECISE LAYOUT
         ======================================== -->
    <div class="bento-grid">
        @foreach($posts as $index => $post)
            @php
                // Precise pattern for 6 items per page
                $bentoClass = match($index % 6) {
                    0 => 'bento-featured',   // First: large 2x2
                    1 => 'bento-standard',   // Standard 1x1
                    2 => 'bento-standard',   // Standard 1x1
                    3 => 'bento-wide',       // Wide 2x1
                    4 => 'bento-standard',   // Standard 1x1
                    5 => 'bento-standard',   // Standard 1x1
                    default => 'bento-standard',
                };
                $titleLimit = $bentoClass === 'bento-featured' ? 70 : ($bentoClass === 'bento-wide' ? 60 : 40);
            @endphp

            <article 
                class="nb-card bento-card {{ $bentoClass }}" 
                x-data="{ liked: false }"
            >
                <!-- Image -->
                @if($post->featured_image)
                    <div class="bento-image">
                        <img src="{{ Storage::url($post->featured_image) }}" alt="{{ $post->title }}">
                    </div>
                @else
                    <div class="bento-image bento-image-placeholder">
                        <span style="font-size: {{ $bentoClass === 'bento-featured' ? '4rem' : '2rem' }};">📝</span>
                    </div>
                @endif

                <!-- Category Badge -->
                @if($post->category)
                    <span class="category-badge">{{ $post->category->name }}</span>
                @endif

                <!-- Content -->
                <div class="bento-content">
                    <h2 class="bento-title">
                        <a href="{{ route('blog.show', $post->slug) }}">
                            {{ Str::limit($post->title, $titleLimit) }}
                        </a>
                    </h2>
                    <div class="bento-stats">
                        <div 
                            class="bento-stat like-btn"
                            :class="{ 'liked': liked }"
                            @click.prevent="liked = !liked"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                            </svg>
                            <span>{{ $post->likes_count }}</span>
                        </div>
                        <div class="bento-stat">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z" />
                            </svg>
                            <span>{{ $post->comments_count }}</span>
                        </div>
                    </div>
                </div>

                <!-- Clickable overlay -->
                <a href="{{ route('blog.show', $post->slug) }}" class="bento-link"></a>
            </article>
        @endforeach
    </div>

    <!-- ========================================
         PAGINATION - COMPACT
         ======================================== -->
    @if($posts->hasPages())
        <div style="border-top: 4px solid #000; padding-top: 1rem; margin-top: 1.5rem;">
            <div style="display: flex; justify-content: center; align-items: center; gap: 0.25rem; flex-wrap: wrap;">
                @if($posts->onFirstPage())
                    <span class="nb-button nb-button-small" style="opacity: 0.4; cursor: not-allowed; padding: 0.35rem 0.6rem; font-size: 0.65rem;">←</span>
                @else
                    <a href="{{ $posts->previousPageUrl() }}" class="nb-button nb-button-small nb-button-white" style="padding: 0.35rem 0.6rem; font-size: 0.65rem;">←</a>
                @endif

                @foreach($posts->getUrlRange(1, $posts->lastPage()) as $page => $url)
                    @if($page == $posts->currentPage())
                        <span class="nb-button nb-button-small nb-button-black" style="padding: 0.35rem 0.6rem; font-size: 0.65rem;">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="nb-button nb-button-small nb-button-white" style="padding: 0.35rem 0.6rem; font-size: 0.65rem;">{{ $page }}</a>
                    @endif
                @endforeach

                @if($posts->hasMorePages())
                    <a href="{{ $posts->nextPageUrl() }}" class="nb-button nb-button-small nb-button-white" style="padding: 0.35rem 0.6rem; font-size: 0.65rem;">→</a>
                @else
                    <span class="nb-button nb-button-small" style="opacity: 0.4; cursor: not-allowed; padding: 0.35rem 0.6rem; font-size: 0.65rem;">→</span>
                @endif
            </div>
        </div>
    @endif
</div>
