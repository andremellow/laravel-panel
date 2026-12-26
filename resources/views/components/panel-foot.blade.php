{{-- The buttons at the end of a side panel. They stay in view while its content scrolls. --}}
<div {{ $attributes->class('sticky -bottom-5 z-10 -mx-5 mt-6 -mb-5 border-t border-panel-line bg-white px-5 py-4 sm:-mx-6 sm:px-6') }}>{{ $slot }}</div>
