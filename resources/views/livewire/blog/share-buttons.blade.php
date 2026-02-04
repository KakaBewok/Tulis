<div style="display: flex; gap: 0.5rem;" x-data="{ copied: false }">
    <!-- Copy Link -->
    <button 
        @click="navigator.clipboard.writeText('{{ $url }}'); copied = true; setTimeout(() => copied = false, 2000)"
        class="nb-button nb-button-white nb-button-small"
    >
        <span x-show="!copied">Copy Link</span>
        <span x-show="copied" style="color: green; font-weight: 900;">Copied!</span>
    </button>

    <!-- WhatsApp -->
    <a href="https://wa.me/?text={{ urlencode($title . ' ' . $url) }}" 
       target="_blank" 
       class="nb-button nb-button-small"
       style="background-color: #25D366; color: #FFF; border-color: #000;">
        <svg style="width: 18px; height: 18px;" fill="currentColor" viewBox="0 0 24 24">
            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.246 2.248 3.484 5.232 3.483 8.413-.003 6.557-5.338 11.892-11.893 11.892-1.997-.001-3.951-.5-5.688-1.448l-6.308 1.656zm6.29-4.143c1.489.881 3.284 1.347 5.114 1.348 5.663 0 10.274-4.612 10.277-10.273.001-2.744-1.067-5.323-3.041-7.299s-4.555-3.043-7.299-3.044c-5.665 0-10.275 4.61-10.278 10.272 0 1.838.466 3.635 1.347 5.124l-1.034 3.775 3.874-1.017z"/>
        </svg>
    </a>

    <!-- Twitter/X -->
    <a href="https://twitter.com/intent/tweet?text={{ urlencode($title) }}&url={{ urlencode($url) }}" 
       target="_blank" 
       class="nb-button nb-button-black nb-button-small">
        <svg style="width: 18px; height: 18px;" fill="currentColor" viewBox="0 0 24 24">
            <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm1.161 17.52h1.833L7.084 4.126H5.117z"/>
        </svg>
    </a>
</div>
