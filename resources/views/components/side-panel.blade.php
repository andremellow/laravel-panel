{{--
    A panel at the right side of the page, for a form or a long choice. The page opens
    it with wire:model.self="panelOpen" or with $flux.modal(name).show().
--}}
@props(['name', 'title', 'description' => null])
<flux:modal flyout :closable="false" :$name {{ $attributes->class('panel-side') }}>
    <div class="flex h-full flex-col">
        <div class="flex shrink-0 items-start justify-between gap-4 border-b border-panel-line p-5 sm:px-6">
            <div class="min-w-0">
                <x-panel::modal-title :for="$name">{{ $title }}</x-panel::modal-title>
                @if ($description)
                    <p class="mt-1 text-sm text-panel-muted">{{ $description }}</p>
                @endif
            </div>
            <flux:modal.close><flux:button size="sm">{{ __('Close') }}</flux:button></flux:modal.close>
        </div>
        <div class="min-h-0 flex-1 overflow-y-auto overscroll-contain p-5 sm:px-6">{{ $slot }}</div>
    </div>
</flux:modal>
