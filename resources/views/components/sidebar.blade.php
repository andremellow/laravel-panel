{{-- As tall as the window. Only the links scroll, apart from the page. As a rail it shows the icons, with the name on hover and focus. --}}
@props(['sections', 'home' => '/', 'name' => config('app.name'), 'user' => null, 'logout' => null, 'brand' => null])
<div class="panel-menu-backdrop" x-data x-on:click="togglePanelMenu(false)" aria-hidden="true"></div>
<aside id="panel-menu" class="sticky top-0 z-40 flex h-dvh flex-col py-5"
    x-data="{ full: document.documentElement.dataset.panelMenu === 'full' }"
    x-on:panel-menu.window="full = document.documentElement.dataset.panelMenu === 'full'"
    x-on:keydown.escape.window="matchMedia('(width < 64rem)').matches && togglePanelMenu(false)">
    <div class="flex h-16 shrink-0 items-center justify-between gap-2">
        <a href="{{ $home }}" class="panel-menu-full min-w-0 truncate px-3 text-lg font-bold">{{ $brand ?? $name }}</a>
        <flux:tooltip :content="__('Open menu')" position="right" class="panel-menu-toggle">
            <button type="button" class="panel-nav-link" x-on:click="togglePanelMenu()" x-bind:aria-expanded="full.toString()" aria-controls="panel-menu-links">
                <x-panel::icon name="sidebar" /><span class="sr-only" x-text="full ? @js(__('Close menu')) : @js(__('Open menu'))">{{ __('Menu') }}</span>
            </button>
        </flux:tooltip>
    </div>

    <div id="panel-menu-links" class="panel-menu-links min-h-0 flex-1 overflow-x-hidden overflow-y-auto overscroll-contain pb-6">
        @foreach ($sections as $section => $items)
            <div class="panel-menu-section"><span class="panel-menu-full">{{ $section }}</span></div>
            <nav class="mt-3 space-y-1 text-sm font-semibold" aria-label="{{ $section }}">
                @foreach ($items as $item)
                    @php($current = $item->isCurrent())
                    <flux:tooltip :content="$item->label" position="right" class="block">
                        <a @class(['panel-nav-link', 'is-active' => $current]) href="{{ $item->url() }}" @if ($current) aria-current="page" @endif>
                            <x-panel::icon :name="$item->icon" /><span class="panel-menu-label">{{ $item->label }}</span>
                        </a>
                    </flux:tooltip>
                @endforeach
            </nav>
        @endforeach
    </div>

    @if ($user)
        <div class="panel-menu-full mt-3 shrink-0 rounded-2xl border border-current/10 bg-current/5 p-3.5">
            <div class="truncate text-sm font-semibold">{{ $user->name }}</div>
            <div class="mt-1 truncate text-[11px] opacity-70">{{ $user->email }}</div>
            @if ($logout)
                <form method="POST" action="{{ $logout }}" class="mt-3">
                    @csrf
                    <button type="submit" class="w-full rounded-xl border border-current/10 bg-current/5 px-3 py-2 text-xs font-bold transition hover:bg-current/10">{{ __('Sign out') }}</button>
                </form>
            @endif
        </div>
    @endif
    {{-- Every page is a new load: go back to where the links were, without a jump. It runs last, when the links have their final height. --}}
    <script @if ($nonce = Vite::cspNonce()) nonce="{{ $nonce }}" @endif>
        (links => {
            links.scrollTop = sessionStorage.getItem('panel-menu-scroll') ?? 0;
            links.querySelector('[aria-current]')?.scrollIntoView({ block: 'nearest' });
            links.addEventListener('scroll', () => sessionStorage.setItem('panel-menu-scroll', links.scrollTop), { passive: true });
        })(document.getElementById('panel-menu-links'));
    </script>
</aside>
