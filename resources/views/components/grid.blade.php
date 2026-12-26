{{--
    Two columns that become one on a narrow screen: the cards of a page, or with "fields"
    the fields of a form. Something that needs the whole width goes in the component "wide".
--}}
@props(['fields' => false])
<div {{ $attributes->class(['grid', $fields ? 'gap-4 sm:grid-cols-2' : 'items-start gap-6 xl:grid-cols-2']) }}>{{ $slot }}</div>
