{{--
    Commands to run somewhere else, one on each line, with a button that copies them all.
    Long ones go on to the next line. With "example" they are only to read: no button.
--}}
@props(['label', 'value', 'example' => false])
<div {{ $attributes->class('panel-code') }} @unless ($example) x-data="{ copied: false }" @endunless>
    <div class="flex min-h-10 items-center justify-between gap-3 border-b border-panel-line px-4">
        <span class="text-xs font-bold text-panel-text">{{ $label }}</span>
        @unless ($example)
            <button type="button" class="panel-link py-2" aria-label="{{ __('Copy') }}: {{ $label }}"
                x-on:click="navigator.clipboard?.writeText($refs.code.textContent).then(() => { copied = true; setTimeout(() => copied = false, 2000) })">
                <span x-show="! copied">{{ __('Copy') }}</span><span x-cloak x-show="copied" role="status">{{ __('Copied') }}</span>
            </button>
        @endunless
    </div>
    <pre class="px-4 py-3 text-[.8125rem] leading-relaxed whitespace-pre-wrap [overflow-wrap:anywhere]"><code x-ref="code">{{ $value }}</code></pre>
</div>
