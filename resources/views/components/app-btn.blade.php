@props(['icon', 'label', 'color' => 'text-white'])
<button class="flex flex-col items-center justify-center p-4 bg-white/5 hover:bg-white/10 border border-white/5 rounded-xl transition-all hover:scale-[1.02] active:scale-95 group">
    <div @class(["text-2xl mb-2", $color])>
        @if($icon == 'gear') ⚙️ @elseif($icon == 'calc') 🧮 @elseif($icon == 'crop') ✂️ @else 🎬 @endif
    </div>
    <span class="text-[10px] font-medium text-gray-300 group-hover:text-white">{{ $label }}</span>
</button>