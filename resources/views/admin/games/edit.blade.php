<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Game - RuliGame Admin</title>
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
        .brutalist-input { border: 3px solid #000; background: #fff; transition: all 0.1s; }
        .brutalist-input:focus { outline: none; background: #fef08a; box-shadow: 4px 4px 0px #000; transform: translate(-2px, -2px); }
    </style>
</head>
<body class="bg-yellow-400 text-black min-h-screen p-6">

    <div class="max-w-3xl mx-auto">
        <!-- Header -->
        <div class="flex justify-between items-center mb-8 bg-black text-yellow-400 p-6 brutalist-box-lg">
            <div>
                <h1 class="text-3xl font-extrabold uppercase tracking-tight">EDIT GAME 🎮</h1>
                <p class="text-xs uppercase font-bold tracking-widest text-gray-400 mt-1">Admin Dashboard / Update Catalog</p>
            </div>
            <a href="{{ route('admin.games.index') }}" class="brutalist-btn bg-yellow-400 text-black font-extrabold uppercase px-4 py-2 text-sm">
                ← Kembali
            </a>
        </div>

        @if ($errors->any())
            <div class="brutalist-box bg-red-500 text-white p-5 mb-6">
                <p class="font-bold uppercase mb-2">Terjadi Kesalahan Validasi:</p>
                <ul class="list-disc pl-5 text-sm font-semibold">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Card -->
        <div class="brutalist-box bg-white p-8">
            <form action="{{ route('admin.games.update', $game->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Game Title -->
                <div class="mb-6">
                    <label for="name" class="block text-sm font-extrabold uppercase tracking-wide mb-2">Nama Game</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $game->name) }}" 
                           class="w-full p-3 font-semibold brutalist-input" required>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <!-- Genre -->
                    <div>
                        <label for="genre" class="block text-sm font-extrabold uppercase tracking-wide mb-2">Genre</label>
                        <input type="text" name="genre" id="genre" value="{{ old('genre', $game->genre) }}" 
                               class="w-full p-3 font-semibold brutalist-input" required>
                    </div>

                    <!-- Platform -->
                    <div>
                        <label for="platform" class="block text-sm font-extrabold uppercase tracking-wide mb-2">Platform</label>
                        <input type="text" name="platform" id="platform" value="{{ old('platform', $game->platform) }}" 
                               class="w-full p-3 font-semibold brutalist-input" required>
                    </div>
                </div>

                <!-- Price -->
                <div class="mb-6">
                    <label for="price" class="block text-sm font-extrabold uppercase tracking-wide mb-2">Harga (Rupiah)</label>
                    <input type="number" name="price" id="price" value="{{ old('price', $game->price) }}" min="0" 
                           class="w-full p-3 font-semibold brutalist-input" required>
                </div>

                <!-- Description -->
                <div class="mb-6">
                    <label for="description" class="block text-sm font-extrabold uppercase tracking-wide mb-2">Deskripsi Game</label>
                    <textarea name="description" id="description" rows="4" 
                              class="w-full p-3 font-semibold brutalist-input" required>{{ old('description', $game->description) }}</textarea>
                </div>

                <!-- Thumbnail -->
                <div class="mb-8">
                    <label class="block text-sm font-extrabold uppercase tracking-wide mb-2">Gambar Thumbnail Product</label>
                    
                    <!-- Preview Thumbnail Current -->
                    <div class="mb-4">
                        <p class="text-xs uppercase font-bold text-gray-500 mb-2">Thumbnail Saat Ini:</p>
                        @if($game->thumbnail)
                            <div class="inline-block brutalist-box bg-yellow-400 p-2 overflow-hidden max-w-xs">
                                <img src="{{ filter_var($game->thumbnail, FILTER_VALIDATE_URL) ? $game->thumbnail : asset('storage/' . $game->thumbnail) }}" 
                                     alt="Preview Thumbnail" class="max-h-40 object-cover border-2 border-black">
                            </div>
                        @else
                            <div class="w-40 h-40 bg-yellow-400 border-3 border-black flex items-center justify-center text-3xl brutalist-box">
                                🎮
                            </div>
                        @endif
                    </div>

                    <!-- File Upload Input -->
                    <div class="brutalist-box p-4 bg-gray-50 flex items-center gap-4">
                        <input type="file" name="thumbnail" id="thumbnail" accept="image/*" 
                               class="file:mr-4 file:py-2 file:px-4 file:brutalist-btn file:bg-black file:text-yellow-400 file:font-bold file:uppercase file:text-xs hover:file:cursor-pointer">
                    </div>
                    <p class="text-xs text-gray-500 mt-2 font-medium">Format yang didukung: JPG, JPEG, PNG, GIF, SVG, WEBP. Maksimal 2MB.</p>
                </div>

                <!-- Action Button -->
                <div class="flex gap-4">
                    <button type="submit" class="brutalist-btn bg-black text-yellow-400 font-extrabold uppercase px-6 py-3 text-lg flex-1">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.games.index') }}" 
                       class="brutalist-btn bg-white text-black font-extrabold uppercase px-6 py-3 text-lg text-center flex-1">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>