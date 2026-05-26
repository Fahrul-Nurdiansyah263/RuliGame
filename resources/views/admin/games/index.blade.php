<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Game - RuliGame Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Space Grotesk', sans-serif; }
        .brutalist-box { border: 3px solid #000; box-shadow: 5px 5px 0px #000; }
        .brutalist-box-lg { border: 3px solid #000; box-shadow: 8px 8px 0px #000; }
        .brutalist-btn { border: 3px solid #000; box-shadow: 4px 4px 0px #000; transition: all 0.1s; }
        .brutalist-btn:hover { box-shadow: 2px 2px 0px #000; transform: translate(2px, 2px); }
        .brutalist-btn:active { box-shadow: 0px 0px 0px #000; transform: translate(4px, 4px); }
        .brutalist-table { border: 3px solid #000; border-collapse: separate; border-spacing: 0; }
        .brutalist-table th, .brutalist-table td { border-bottom: 3px solid #000; border-right: 3px solid #000; }
        .brutalist-table th:last-child, .brutalist-table td:last-child { border-right: none; }
        .brutalist-table tr:last-child td { border-bottom: none; }
    </style>
</head>
<body class="bg-yellow-400 text-black min-h-screen p-6">

    <div class="max-w-6xl mx-auto">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8 bg-black text-yellow-400 p-6 brutalist-box-lg">
            <div>
                <h1 class="text-3xl font-extrabold uppercase tracking-tight">KELOLA KATALOG GAME 🎮</h1>
                <p class="text-xs uppercase font-bold tracking-widest text-gray-400 mt-1">Admin Dashboard / Game Management</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('home') }}" class="brutalist-btn bg-white text-black font-extrabold uppercase px-4 py-2 text-sm">
                    Lihat Landing Page
                </a>
                <a href="{{ route('admin.games.create') }}" class="brutalist-btn bg-yellow-400 text-black font-extrabold uppercase px-4 py-2 text-sm">
                    + Tambah Game Baru
                </a>
            </div>
        </div>

        <!-- Success Alert -->
        @if (session('success'))
            <div class="brutalist-box bg-green-500 text-white p-4 mb-6 font-extrabold uppercase tracking-wide">
                🎉 {{ session('success') }}
            </div>
        @endif

        <!-- Game List Table -->
        <div class="brutalist-box bg-white overflow-hidden overflow-x-auto">
            @if($games->isEmpty())
                <div class="p-10 text-center">
                    <p class="text-2xl font-extrabold uppercase mb-4">Belum ada game terdaftar.</p>
                    <a href="{{ route('admin.games.create') }}" class="brutalist-btn bg-yellow-400 text-black font-extrabold uppercase px-6 py-3 inline-block">
                        Mulai Tambah Game
                    </a>
                </div>
            @else
                <table class="w-full text-left brutalist-table">
                    <thead>
                        <tr class="bg-gray-100 font-extrabold uppercase text-sm border-b-3 border-black">
                            <th class="p-4 w-24">Thumbnail</th>
                            <th class="p-4">Nama Game</th>
                            <th class="p-4">Genre / Platform</th>
                            <th class="p-4 text-right">Harga</th>
                            <th class="p-4 text-center w-48">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="font-semibold">
                        @foreach($games as $game)
                            <tr class="hover:bg-yellow-50 transition-colors">
                                <td class="p-4">
                                    @if($game->thumbnail)
                                        <div class="brutalist-box overflow-hidden h-16 w-16 bg-yellow-400">
                                            <img src="{{ filter_var($game->thumbnail, FILTER_VALIDATE_URL) ? $game->thumbnail : asset('storage/' . $game->thumbnail) }}" 
                                                 alt="{{ $game->name }}" class="h-full w-full object-cover">
                                        </div>
                                    @else
                                        <div class="brutalist-box h-16 w-16 bg-yellow-400 flex items-center justify-center text-2xl">
                                            🎮
                                        </div>
                                    @endif
                                </td>
                                <td class="p-4">
                                    <div class="text-lg font-extrabold uppercase leading-tight">{{ $game->name }}</div>
                                    <div class="text-xs text-gray-500 line-clamp-1 mt-1 font-medium">{{ $game->description }}</div>
                                </td>
                                <td class="p-4">
                                    <div class="flex gap-2">
                                        <span class="bg-black text-yellow-400 text-xs font-bold uppercase px-2 py-0.5">{{ $game->genre }}</span>
                                        <span class="border-2 border-black text-xs font-bold uppercase px-2 py-0.5">{{ $game->platform }}</span>
                                    </div>
                                </td>
                                <td class="p-4 text-right text-lg font-extrabold">
                                    Rp {{ number_format($game->price, 0, ',', '.') }}
                                </td>
                                <td class="p-4">
                                    <div class="flex gap-2 justify-center">
                                        <a href="{{ route('admin.games.edit', $game->id) }}" 
                                           class="brutalist-btn bg-yellow-400 text-black font-extrabold uppercase px-3 py-1.5 text-xs text-center flex-1">
                                            Edit
                                        </a>
                                        <button type="button" 
                                                onclick="openDeleteModal('{{ addslashes($game->name) }}', '{{ route('admin.games.destroy', $game->id) }}')" 
                                                class="brutalist-btn bg-black text-white font-extrabold uppercase px-3 py-1.5 text-xs text-center flex-1">
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    <!-- Modal Overlay untuk Konfirmasi Hapus (Neo-Brutalism Style) -->
    <div id="delete-modal" class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center hidden z-50 p-4 transition-all duration-100">
        <div class="brutalist-box-lg bg-white max-w-md w-full p-8 relative">
            <div class="text-center">
                <span class="text-6xl mb-4 block">⚠️</span>
                <h3 class="text-3xl font-extrabold uppercase mb-2 tracking-tight">HAPUS GAME?</h3>
                <p class="text-sm font-semibold text-gray-700 mb-6">
                    Apakah Anda yakin ingin menghapus game <span id="modal-game-name" class="font-extrabold bg-yellow-200 px-1 border border-black"></span> dari katalog? Tindakan ini tidak bisa dibatalkan.
                </p>
                <form id="modal-delete-form" action="" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="flex gap-4">
                        <button type="submit" class="brutalist-btn bg-red-500 text-white font-extrabold uppercase px-4 py-3 flex-1 text-sm tracking-wide">
                            Ya, Hapus!
                        </button>
                        <button type="button" onclick="closeDeleteModal()" class="brutalist-btn bg-white text-black font-extrabold uppercase px-4 py-3 flex-1 text-sm tracking-wide">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openDeleteModal(name, actionUrl) {
            document.getElementById('modal-game-name').innerText = name;
            document.getElementById('modal-delete-form').action = actionUrl;
            
            const modal = document.getElementById('delete-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeDeleteModal() {
            const modal = document.getElementById('delete-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        // Close modal when clicking outside of the modal box
        window.onclick = function(event) {
            const modal = document.getElementById('delete-modal');
            if (event.target === modal) {
                closeDeleteModal();
            }
        }
    </script>
</body>
</html>