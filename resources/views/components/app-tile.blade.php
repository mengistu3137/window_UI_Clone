@props(['icon', 'label'])
<div class="flex flex-col items-center justify-center p-3 rounded-xl bg-white/5 hover:bg-white/10 border border-white/5 transition-all cursor-pointer">
    <span class="text-2xl mb-1">{{ $icon }}</span>
    <span class="text-[10px] text-center text-gray-300 leading-tight">{{ $label }}</span>
</div>