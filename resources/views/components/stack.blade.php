{{-- One thing below the other, with the same space between them: inside a card, or with "cards" the cards of a page. --}}
@props(['cards' => false])
<div {{ $attributes->class([$cards ? 'space-y-6' : 'space-y-4']) }}>{{ $slot }}</div>
