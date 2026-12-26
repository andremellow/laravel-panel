@use(Workbench\App\Theme)
@php($theme = Theme::current())
<x-panel::layout :$title :sections="Workbench\App\Navigation::sections()" kicker="Example company" :home="route('people')"
    :user="(object) ['name' => 'Ana Example', 'email' => 'ana@example.com']" :logout="route('sign-out')" :theme-color="$theme->colors()['brand'] ?? '#102f50'">
    <x-slot:head>
        <link rel="stylesheet" href="/demo.css">
        <style>{!! $theme->css() !!}</style>
    </x-slot:head>
    <x-slot:actions>
        <nav class="flex items-center gap-1 max-sm:hidden" aria-label="Colors">
            @foreach (Theme::cases() as $case)
                <a href="{{ route('theme', $case) }}" title="{{ $case->name }}" aria-label="{{ $case->name }}" @if ($case === $theme) aria-current="true" @endif
                   class="block rounded-full border-2 p-0.5 {{ $case === $theme ? 'border-slate-500' : 'border-transparent' }}">
                    <span class="block size-5 rounded-full" style="background: linear-gradient(135deg, {{ $case->colors()['brand'] ?? '#102f50' }} 50%, {{ $case->colors()['highlight'] ?? '#f5ae48' }} 50%)"></span>
                </a>
            @endforeach
        </nav>
    </x-slot:actions>
    {{ $slot }}
</x-panel::layout>
