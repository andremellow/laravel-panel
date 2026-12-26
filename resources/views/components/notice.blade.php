{{-- A box with a message inside a page or a card: "info", "warning" or "danger". --}}
@props(['variant' => 'info'])
<div {{ $attributes->class(['rounded-xl p-4 text-sm', match ($variant) {
    'info' => 'bg-slate-50',
    'warning' => 'bg-amber-50 font-semibold text-amber-900',
    'danger' => 'border border-red-200 bg-red-50 font-semibold text-red-800',
}])->merge(['role' => $variant === 'danger' ? 'alert' : 'status']) }}>{{ $slot }}</div>
