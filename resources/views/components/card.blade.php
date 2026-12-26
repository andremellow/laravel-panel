{{-- The white box everything sits in. Without a title it is only the box. --}}
@props(['title' => null, 'description' => null])
<section {{ $attributes->class('panel-card min-w-0 p-5 sm:p-6') }}>
    @if ($title)
        <h2 class="text-base font-bold">{{ $title }}</h2>
        @if ($description)
            <p class="mt-1 text-sm text-panel-muted">{{ $description }}</p>
        @endif
        <div class="mt-5">{{ $slot }}</div>
    @else
        {{ $slot }}
    @endif
</section>
