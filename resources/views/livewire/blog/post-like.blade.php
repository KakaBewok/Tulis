<button 
    wire:click="toggleLike" 
    style="
        display: flex; 
        align-items: center; 
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        background-color: {{ $isLiked ? '#000' : '#FFF' }};
        color: {{ $isLiked ? '#FFF' : '#000' }};
        border: 4px solid #000;
        box-shadow: 4px 4px 0px 0px #000;
        font-weight: 900;
        font-size: 0.875rem;
        text-transform: uppercase;
        cursor: pointer;
        transition: transform 0.2s ease-out, box-shadow 0.2s ease-out, background-color 0.15s ease;
    "
    x-data="{ pressed: false }"
    x-on:click="pressed = true; setTimeout(() => pressed = false, 200)"
    :style="pressed ? 'transform: scale(1.05); box-shadow: 2px 2px 0px 0px #000;' : ''"
>
    <svg 
        xmlns="http://www.w3.org/2000/svg" 
        style="
            width: 20px; 
            height: 20px;
            transition: transform 0.2s ease-out;
        "
        :style="pressed ? 'transform: scale(1.1);' : ''"
        fill="{{ $isLiked ? '#FFD600' : 'none' }}" 
        viewBox="0 0 24 24" 
        stroke="currentColor" 
        stroke-width="2"
    >
        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
    </svg>
    <span>{{ $likesCount }} {{ Str::plural('Like', $likesCount) }}</span>
</button>
