{{--
    Sign in, create an account, forgot password: the logo and one card in the middle
    of the page. "heading" and "description" open the card. Slots: head, brand and footer.
--}}
@props(['title', 'heading' => $title, 'description' => null, 'name' => config('app.name'), 'themeColor' => null, 'head' => null, 'brand' => null, 'footer' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @if ($themeColor)<meta name="theme-color" content="{{ $themeColor }}">@endif
    <title>{{ $title }} — {{ $name }}</title>
    {{ $head }}
    @livewireStyles
</head>
<body class="grid min-h-screen place-items-center bg-panel-brand p-6 antialiased">
    <div class="flex w-full max-w-md flex-col items-center">
        <div class="mb-8 text-2xl font-bold text-[var(--panel-on-brand)]">{{ $brand ?? $name }}</div>
        <main class="w-full rounded-[28px] bg-white p-8 shadow-2xl">
            <h1 class="text-center text-2xl font-bold">{{ $heading }}</h1>
            @if ($description)
                <p class="mt-2 text-center text-sm text-slate-500">{{ $description }}</p>
            @endif
            {{ $slot }}
            @if ($footer)
                <div class="mt-6 text-center text-sm">{{ $footer }}</div>
            @endif
        </main>
    </div>
    @livewireScripts
    {!! app('flux')->scripts() !!}
</body>
</html>
