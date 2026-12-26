{{-- A short confirmation. Components send it with $this->dispatch('toast', message: ...) or flash "toast" before a redirect. --}}
<div x-data="{ message: @js(session('toast', '')), timer: null, show(message) { this.message = message; clearTimeout(this.timer); this.timer = setTimeout(() => this.message = '', 6000) } }"
     x-init="message && show(message)"
     x-on:toast.window="show($event.detail.message)"
     aria-label="{{ __('Notification') }}" class="pointer-events-none fixed inset-x-0 top-24 z-50 flex justify-center px-5" role="status" aria-live="polite">
    <div x-show="message" x-cloak x-transition.opacity x-text="message" class="rounded-xl bg-panel-brand px-4 py-2.5 text-sm font-semibold text-[var(--panel-on-brand)] shadow-lg"></div>
</div>
