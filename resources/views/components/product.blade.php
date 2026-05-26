@props(['games'])

<section id="product" class="border-b-4 border-black px-6 py-20 bg-white">
    <div class="max-w-6xl mx-auto">
        <div class="mb-12">
            <span class="bg-yellow-400 border-2 border-black font-bold uppercase text-xs px-3 py-1 tracking-widest">Store</span>
            <h2 class="text-5xl font-extrabold uppercase mt-3 tracking-tight">Game Pilihan</h2>
        </div>

        @if($games->isEmpty())
            <div class="brutalist-box bg-yellow-400 p-10 text-center">
                <p class="text-2xl font-extrabold uppercase">Belum ada game tersedia.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($games as $game)
                    <div class="brutalist-box bg-white overflow-hidden group">
                        @if($game->thumbnail)
                            <img src="{{ filter_var($game->thumbnail, FILTER_VALIDATE_URL) ? $game->thumbnail : asset('storage/' . $game->thumbnail) }}"
                                 alt="{{ $game->name }}"
                                 class="w-full h-52 object-cover border-b-3 border-black group-hover:opacity-90 transition">
                        @else
                            <div class="w-full h-52 bg-yellow-400 border-b-4 border-black flex items-center justify-center text-5xl">
                                🎮
                            </div>
                        @endif
                        <div class="p-5">
                            <div class="flex gap-2 mb-2 flex-wrap">
                                <span class="bg-black text-yellow-400 text-xs font-bold uppercase px-2 py-0.5">{{ $game->genre }}</span>
                                <span class="border-2 border-black text-xs font-bold uppercase px-2 py-0.5">{{ $game->platform }}</span>
                            </div>
                            <h3 class="text-xl font-extrabold uppercase leading-tight mb-2">{{ $game->name }}</h3>
                            <p class="text-sm text-gray-700 mb-4 line-clamp-2">{{ $game->description }}</p>
                            <div class="flex items-center justify-between">
                                <span class="text-2xl font-extrabold">
                                    Rp {{ number_format($game->price, 0, ',', '.') }}
                                </span>
                                <button class="brutalist-btn bg-yellow-400 font-extrabold uppercase text-sm px-4 py-2">
                                    Beli →
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>