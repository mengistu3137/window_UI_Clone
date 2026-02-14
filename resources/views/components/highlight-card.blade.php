@props(['icon', 'title'])
<div class="flex items-center gap-3 bg-white/5 hover:bg-white/10 p-2.5 rounded-xl border border-white/5 cursor-pointer transition-all">
    <div class="w-10 h-10 rounded-lg bg-red-500/20 flex items-center justify-center text-xl shadow-inner">{{ $icon }}</div>
    <p class="text-[10px] leading-tight font-semibold text-gray-200">{{ $title }}</p>
</div>