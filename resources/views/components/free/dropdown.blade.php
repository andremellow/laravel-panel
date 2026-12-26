<flux:select :$id :$invalid aria-label="{{ $label }}" {{ $attributes }}>
    <option value="" @if ($empty === null) disabled @endif>{{ $empty ?? __('Choose') }}</option>
    @foreach ($grouped ? $options : ['' => $options] as $title => $group)
        @if ($grouped)<optgroup label="{{ $title }}">@endif
        @foreach ($group as $value => $text)
            <option value="{{ $value }}" wire:key="{{ $value }}">{{ $text }}</option>
        @endforeach
        @if ($grouped)</optgroup>@endif
    @endforeach
</flux:select>
