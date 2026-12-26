{{-- A button that asks before it acts, or a text link with "link". The slot says what will happen. --}}
@props(['label', 'title', 'action', 'button' => $label, 'danger' => false, 'primary' => false, 'link' => false])
@php($name = 'confirm-'.md5($action.$label))
<div x-data class="contents">
    @if ($link)
        <x-panel::link x-on:click="$flux.modal('{{ $name }}').show()" aria-haspopup="dialog">{{ $label }}</x-panel::link>
    @else
        <flux:button :variant="$primary ? 'primary' : 'outline'" :size="$primary ? 'base' : 'sm'" :color="$danger && ! $primary ? 'red' : null" x-on:click="$flux.modal('{{ $name }}').show()" aria-haspopup="dialog">{{ $label }}</flux:button>
    @endif
    <flux:modal :$name :closable="false" class="w-full max-w-md text-left">
        <x-panel::modal-title :for="$name">{{ $title }}</x-panel::modal-title>
        <div class="mt-2 text-sm font-normal text-slate-600">{{ $slot }}</div>
        <div class="mt-6 flex justify-end gap-2">
            <flux:modal.close><flux:button>{{ __('Cancel') }}</flux:button></flux:modal.close>
            <flux:button :variant="$danger ? 'danger' : 'primary'" wire:click="{{ $action }}" x-on:click="$flux.modal('{{ $name }}').close()">{{ $button }}</flux:button>
        </div>
    </flux:modal>
</div>
