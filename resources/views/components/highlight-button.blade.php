{{-- The one button of the sign-in pages, in the highlight color. Every other button is a flux:button. --}}
<flux:button type="submit" variant="primary" {{ $attributes->class('panel-highlight-button w-full') }}>{{ $slot }}</flux:button>
