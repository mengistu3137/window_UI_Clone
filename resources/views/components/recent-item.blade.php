@props(['label', 'type' => 'file'])
<div class="flex items-center gap-3 p-2 rounded-md hover:bg-white/10 cursor-pointer transition-all group">
    <div @class([
        'w-6 h-6 rounded flex items-center justify-center text-[10px] font-bold',
        'bg-blue-600' => $type == 'db',
        'bg-blue-800' => $type == 'word',
        'bg-yellow-500' => $type == 'folder',
        'bg-sky-500' => $type == 'code',
    ])>
        {{ strtoupper(substr($label, 0, 1)) }}
    </div>
    <span class="text-xs text-gray-200 truncate">{{ $label }}</span>
</div>