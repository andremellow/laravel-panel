{{--
    A page of the panel. The app calls it once, in its own layout, with the menu, the
    person and the logo. "sections" is a list of MenuItem by the title of the section.
    "logout" is the address the sign out button posts to. Slots: head (the app's
    @vite), brand (the logo, on the color of the brand) and actions (in the header).
--}}
@props(['title', 'sections', 'name' => config('app.name'), 'kicker' => null, 'home' => '/', 'user' => null, 'logout' => null, 'themeColor' => null, 'head' => null, 'brand' => null, 'actions' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @if ($themeColor)<meta name="theme-color" content="{{ $themeColor }}">@endif
    <title>{{ $title }} — {{ $name }}</title>
    {{-- The menu is "full" or a "rail" of icons. Wide screens remember the choice; smaller ones
         start with the rail and open the menu over the page. Here, before the page is drawn, so it does not jump. --}}
    <script @if ($nonce = Vite::cspNonce()) nonce="{{ $nonce }}" @endif>
        (() => {
            const root = document.documentElement, wide = matchMedia('(width >= 64rem)');
            const show = full => { root.dataset.panelMenu = full ? 'full' : 'rail'; dispatchEvent(new Event('panel-menu')); };
            const start = () => show(wide.matches && localStorage.getItem('panel-menu') !== 'rail');

            window.togglePanelMenu = (full = root.dataset.panelMenu === 'rail') => {
                if (wide.matches) localStorage.setItem('panel-menu', full ? 'full' : 'rail');
                show(full);
            };
            wide.addEventListener('change', start);
            start();
        })();
    </script>
    {{ $head }}
    @livewireStyles
</head>
<body class="min-h-screen antialiased">
    <div class="panel-shell grid min-h-screen">
        <x-panel::sidebar :$sections :$home :$name :$user :$logout :$brand />
        <main class="min-w-0">
            <x-panel::header :$title :$kicker :$user :$logout :$actions />
            <div class="mx-auto max-w-[1480px] p-5 sm:p-8">
                {{ $slot }}
            </div>
        </main>
    </div>
    <x-panel::toast />
    @livewireScripts
    {{-- Not @fluxScripts: that one also asks Livewire to add its scripts to other pages, and they are already here. --}}
    {!! app('flux')->scripts() !!}
</body>
</html>
