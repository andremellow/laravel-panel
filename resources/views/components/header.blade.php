{{-- Stays at the top. "kicker" is the small line above the title, such as the name of the company that is open. --}}
@props(['title', 'kicker' => null, 'user' => null, 'logout' => null, 'actions' => null])
<header class="sticky top-0 z-30 flex min-h-20 items-center justify-between gap-4 border-b border-slate-200/80 bg-white/90 px-5 backdrop-blur-xl sm:px-8">
    <div class="min-w-0">
        @if ($kicker)<div class="panel-kicker truncate">{{ $kicker }}</div>@endif
        <h1 class="truncate text-lg font-bold tracking-[-.02em]">{{ $title }}</h1>
    </div>
    <div class="flex shrink-0 items-center gap-3">
        {{ $actions }}
        @if ($user)<span class="hidden text-sm font-semibold text-slate-600 sm:inline">{{ $user->name }}</span>@endif
        @if ($logout)
            <form method="POST" action="{{ $logout }}">
                @csrf
                <button type="submit" class="whitespace-nowrap rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-bold text-slate-600">{{ __('Sign out') }}</button>
            </form>
        @endif
    </div>
</header>
