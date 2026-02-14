@props(['title'])
<div>
    <h4 class="text-[10px] font-bold uppercase text-gray-400 mb-3 tracking-wider">{{ $title }}</h4>
    {{ $slot }}
</div>