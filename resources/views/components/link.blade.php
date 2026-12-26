{{-- A small bold link, or a button that looks like one when it has no href. --}}
@if ($attributes->has('href'))
    <a {{ $attributes->class('panel-link') }}>{{ $slot }}</a>
@else
    <button type="button" {{ $attributes->class('panel-link') }}>{{ $slot }}</button>
@endif
