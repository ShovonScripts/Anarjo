<button wire:click="toggle" class="inline-flex items-center gap-2 text-sm press-scale {{ $wishlisted ? 'text-brand-600' : 'text-neutral-500 hover:text-brand-600' }}">
    <svg class="w-5 h-5 transition-transform duration-150 {{ $wishlisted ? 'scale-110' : '' }}" viewBox="0 0 24 24" fill="{{ $wishlisted ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
    </svg>
    <span>{{ $wishlisted ? 'Saved' : 'Save' }}</span>
</button>
