<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Windows 11 Search UI</title>
    
    <!-- Vite for Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Alpine.js (Necessary for the x-data logic to work) -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<!-- INSERT YOUR SECTION HERE -->
<body x-data="{ activeRecent: 'MySQL Workbench 8.0 CE', search: '' }" 
      class="h-screen w-full flex items-center justify-center bg-[url('https://i.imgur.com/8Qj8j3X.jpg')] bg-cover">

    <div class="w-[850px] h-[600px] rounded-xl overflow-hidden shadow-2xl flex win-acrylic border border-white/10 text-white">
        
        <!-- Sidebar -->
        <aside class="w-64 p-4 flex flex-col bg-win-sidebar border-r border-white/5">
            <h2 class="text-[11px] font-bold text-gray-400 mb-4 uppercase tracking-tighter px-2">Recent</h2>
            <div class="space-y-0.5">
                <template x-for="item in ['MySQL Workbench 8.0 CE', 'Word', 'OFCO', 'Visual Studio Code']">
                    <div @click="activeRecent = item"
                         :class="activeRecent === item ? 'bg-white/10' : 'hover:bg-white/5'"
                         class="flex items-center gap-3 p-2 rounded-md cursor-pointer transition-all duration-200">
                        <div class="w-6 h-6 rounded bg-blue-600 flex items-center justify-center text-[8px] font-bold" x-text="item[0]"></div>
                        <span class="text-xs font-medium" x-text="item"></span>
                    </div>
                </template>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-6 flex flex-col">
            <div class="mb-6 relative group">
                <span class="absolute left-3 top-2.5 text-gray-400">🔍</span>
                <input type="text" x-model="search" placeholder="Type here to search" 
                       class="w-full bg-black/20 border border-white/10 rounded-full py-2 px-10 text-sm focus:outline-none focus:border-win-accent focus:bg-black/40 transition-all">
            </div>

            <div x-show="!search" x-transition.opacity>
                <div class="grid grid-cols-3 gap-4 mb-8">
                    <div class="col-span-2 relative h-48 rounded-2xl overflow-hidden group cursor-pointer shadow-lg">
                        <img src="https://images.unsplash.com/photo-1518199266791-5375a83190b7?q=80&w=600" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-transparent to-transparent p-5 flex flex-col justify-end">
                            <h3 class="text-xl font-bold flex items-center gap-2 italic">Valentine's Day <span class="text-sm">❯</span></h3>
                        </div>
                    </div>
                    <div class="flex flex-col gap-2">
                        <x-highlight-card icon="🌹" title="Send a rose – make it a sticker" />
                        <x-highlight-card icon="🎁" title="Last-minute gift ideas" />
                        <x-highlight-card icon="❓" title="Grow closer: 15 questions for couples" />
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-8">
                    <x-section title="Top apps">
                        <div class="grid grid-cols-2 gap-2">
                            <x-app-btn icon="gear" label="Settings" />
                            <x-app-btn icon="calc" label="Calculator" />
                            <x-app-btn icon="crop" label="Snipping Tool" />
                            <x-app-btn icon="play" label="Video Player" />
                        </div>
                    </x-section>
                    <x-section title="AI Tools">
                        <div class="grid grid-cols-2 gap-2">
                            <x-app-btn icon="sparkles" label="Create with AI" color="text-win-accent" />
                            <x-app-btn icon="search" label="Search with AI" />
                            <x-app-btn icon="image" label="Image Creator" />
                            <x-app-btn icon="video" label="Video Creator" />
                        </div>
                    </x-section>
                </div>
            </div>

            <div x-show="search" x-transition class="text-center mt-20 text-gray-400 italic">
                Searching for "<span x-text="search"></span>"...
            </div>
        </main>
    </div>
</body>
</html>