{{-- How many records there are, and the buttons to go through them. For Livewire with WithPagination. --}}
@props(['page', 'noun'])
<div class="mt-4 flex flex-wrap items-center justify-between gap-3 text-sm text-slate-600">
    <span>{{ number_format($page->total()) }} {{ Str::plural($noun, $page->total()) }}@if ($page->hasPages()), {{ __('showing :first to :last', ['first' => $page->firstItem(), 'last' => $page->lastItem()]) }}@endif</span>
    @if ($page->hasPages())
        <nav class="flex items-center gap-2" aria-label="{{ __('Pages of results') }}">
            <flux:button size="sm" wire:click="previousPage" :disabled="$page->onFirstPage()">{{ __('Previous') }}</flux:button>
            <span>{{ __('Page :page of :pages', ['page' => $page->currentPage(), 'pages' => $page->lastPage()]) }}</span>
            <flux:button size="sm" wire:click="nextPage" :disabled="! $page->hasMorePages()">{{ __('Next') }}</flux:button>
        </nav>
    @endif
</div>
