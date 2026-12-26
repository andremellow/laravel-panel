{{-- Drag handle of a row inside wire:sort. With the keyboard, the arrows move the row. "action" receives the id and the new position. --}}
@props(['id', 'position', 'name', 'action'])
@php($focus = "document.getElementById('handle-{$id}')?.focus()")
<button type="button" wire:sort:handle id="handle-{{ $id }}" class="panel-handle" aria-label="{{ __('Move :name. Use the up and down arrow keys.', ['name' => $name]) }}"
        x-on:keydown.up.prevent="$wire.{{ $action }}({{ Js::from($id) }}, {{ max($position - 1, 0) }}).then(() => {{ $focus }})"
        x-on:keydown.down.prevent="$wire.{{ $action }}({{ Js::from($id) }}, {{ $position + 1 }}).then(() => {{ $focus }})">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" class="size-4" fill="currentColor" aria-hidden="true"><path d="M5 3.5a1.25 1.25 0 1 0 2.5 0 1.25 1.25 0 0 0-2.5 0zM8.5 3.5a1.25 1.25 0 1 0 2.5 0 1.25 1.25 0 0 0-2.5 0zM5 8a1.25 1.25 0 1 0 2.5 0A1.25 1.25 0 0 0 5 8zM8.5 8A1.25 1.25 0 1 0 11 8a1.25 1.25 0 0 0-2.5 0zM5 12.5a1.25 1.25 0 1 0 2.5 0 1.25 1.25 0 0 0-2.5 0zM8.5 12.5a1.25 1.25 0 1 0 2.5 0 1.25 1.25 0 0 0-2.5 0z"/></svg>
</button>
