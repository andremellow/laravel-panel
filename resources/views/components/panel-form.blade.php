{{--
    The form in a side panel that adds or edits one record, for the trait EditsInPanel:
    the fields (the slot), what was added since it opened, and the buttons. "deleteText"
    says what happens when the record is deleted; leave it out to not offer that.
--}}
@props(['noun', 'isNew', 'added' => [], 'canSave' => false, 'deleteTitle' => null, 'deleteText' => null])
<form wire:submit="save" data-panel-form>
    @if ($added !== [])
        <x-panel::notice class="mb-5">
            <p class="font-semibold">{{ __('Added now: :count', ['count' => count($added)]) }}</p>
            <ul class="mt-1 list-inside list-disc text-slate-600">@foreach ($added as $text)<li class="[overflow-wrap:anywhere]">{{ $text }}</li>@endforeach</ul>
        </x-panel::notice>
    @endif

    <fieldset class="space-y-4" @disabled(! $canSave)>{{ $slot }}</fieldset>

    @if ($canSave || $deleteText !== null)
        <x-panel::panel-foot>
            @error('panel')
                <p class="mb-3 text-sm font-semibold text-red-700" role="alert">{{ $message }}</p>
            @enderror
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    @if ($deleteText !== null)
                        <x-panel::confirm :label="__('Delete :noun', ['noun' => $noun])" :title="$deleteTitle" action="delete" danger>{{ $deleteText }}</x-panel::confirm>
                    @endif
                </div>
                <div class="flex items-center gap-2">
                    @if ($isNew)
                        <flux:modal.close><flux:button>{{ __('Done') }}</flux:button></flux:modal.close>
                    @endif
                    @if ($canSave)
                        <flux:button type="submit" variant="primary">{{ $isNew ? __('Add :noun', ['noun' => $noun]) : __('Save') }}</flux:button>
                    @endif
                </div>
            </div>
        </x-panel::panel-foot>
    @endif
</form>
