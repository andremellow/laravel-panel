{{-- The name of a record in a table. With href it goes to its page, without one it opens the side panel. --}}
@if ($attributes->has('href'))
    <a {{ $attributes->class('panel-row-link') }}>{{ $slot }}</a>
@else
    <button type="button" aria-haspopup="dialog" {{ $attributes->class('panel-row-link') }}>{{ $slot }}</button>
@endif
