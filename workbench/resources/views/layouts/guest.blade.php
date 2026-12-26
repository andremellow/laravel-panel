<x-panel::guest-layout :$title :heading="$heading ?? $title" :description="$description ?? null">
    <x-slot:head>
        <link rel="stylesheet" href="/demo.css">
        <style>{!! Workbench\App\Theme::current()->css() !!}</style>
    </x-slot:head>
    {{ $slot }}
    <x-slot:footer><flux:link href="#">Forgot your password?</flux:link></x-slot:footer>
</x-panel::guest-layout>
