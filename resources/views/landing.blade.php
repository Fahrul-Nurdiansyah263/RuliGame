<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RuliGame - Store Game Terbaik</title>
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
    </style>
</head>
<body class="bg-yellow-400 text-black">

    <x-navbar />
    <x-hero />
    <x-service />
    <x-about />
    <x-product :games="$games" />
    <x-testimonial />
    <x-footer />

</body>
</html>