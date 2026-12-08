<div class="mt-12 border-t border-neutral-200 pt-10">
    {{-- Header --}}
    <div class="flex items-center justify-between gap-4 mb-6">
        <div class="flex items-center gap-2.5">
            <h2 class="font-serif text-xl sm:text-2xl font-bold tracking-tight text-neutral-900">
                Comments
            </h2>
            <span class="inline-flex items-center justify-center px-2 py-0.5 text-xs font-semibold bg-neutral-100 text-neutral-700 border border-neutral-200 rounded-full">
                {{ $comments->count() }}
            </span>
        </div>
        <span class="text-[11px] font-semibold uppercase tracking-widest text-neutral-400">Reader Discussion</span>
    </div>

    {{-- Comment Submission Confirmation --}}
    <div
        x-data="{ submitted: false }"
        x-on:comment-added.window="submitted = true; setTimeout(() => submitted = false, 6000)"
        x-show="submitted"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-1"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        x-cloak
        class="mb-5 px-4 py-3 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm flex items-center gap-2.5"
    >
        <svg class="w-4 h-4 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
        <span>Thank you! Your comment has been submitted and will appear once approved.</span>
    </div>

    {{-- Comment Form / Login Callout --}}
    @auth
        <form wire:submit="addComment" class="bg-neutral-50 border border-neutral-200 p-4 sm:p-5 mb-8">
            <label for="book-comment-body" class="block text-xs font-semibold uppercase tracking-wider text-neutral-600 mb-2">
                Leave a Comment
            </label>
            <textarea
                id="book-comment-body"
                wire:model="body"
                rows="3"
                placeholder="Write a comment..."
                class="w-full bg-white border border-neutral-300 px-3.5 py-2.5 text-sm text-neutral-800 placeholder-neutral-400 focus:outline-none focus:border-neutral-900 transition-colors resize-y"
            ></textarea>
            @error('body')
                <p class="text-brand-600 text-xs mt-1.5">{{ $message }}</p>
            @enderror
            <div class="flex flex-wrap items-center justify-between gap-3 mt-3">
                <p class="text-xs text-neutral-400">Your comment will appear once approved by a moderator.</p>
                <button type="submit" wire:loading.attr="disabled" class="btn-primary btn-sm text-xs tracking-wider uppercase press-scale">
                    <span wire:loading.remove wire:target="addComment">Post Comment</span>
                    <span wire:loading wire:target="addComment">Posting...</span>
                </button>
            </div>
        </form>
    @else
        <div class="bg-neutral-50 border border-neutral-200 px-4 py-3.5 mb-8 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 text-sm text-neutral-600">
                <svg class="w-4 h-4 text-neutral-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                </svg>
                <span>Want to join the discussion? Sign in to leave a comment.</span>
            </div>
            <a href="{{ route('login') }}" class="btn-outline btn-sm text-xs tracking-wider uppercase shrink-0">Login</a>
        </div>
    @endauth

    {{-- Comments List --}}
    @if($comments->count())
        <div class="space-y-3.5">
            @foreach($comments as $comment)
                <article class="bg-white border border-neutral-200 p-4 sm:p-5 hover:border-neutral-300 transition-colors">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-full bg-brand-50 border border-brand-200 text-brand-700 flex items-center justify-center text-xs font-bold uppercase shrink-0 mt-0.5">
                            {{ mb_substr($comment->user->name, 0, 1) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-baseline justify-between gap-x-3 gap-y-0.5 mb-1.5">
                                <p class="text-sm font-semibold text-neutral-900 truncate">{{ $comment->user->name }}</p>
                                <time class="text-xs text-neutral-400 shrink-0" datetime="{{ $comment->created_at->toIso8601String() }}">
                                    {{ $comment->created_at->diffForHumans() }}
                                </time>
                            </div>
                            <p class="text-sm text-neutral-700 leading-relaxed whitespace-pre-line break-words">{{ $comment->body }}</p>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <div class="border border-dashed border-neutral-200 bg-neutral-50/60 py-8 px-5 text-center">
            <p class="text-sm text-neutral-500">No comments yet. Be the first to share your thoughts!</p>
        </div>
    @endif
</div>
