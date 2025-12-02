<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moba Info</title>

    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

    <style>
        /* Fade-in animation */
        .fade-in {
            animation: fadeIn 1s ease-in-out forwards;
            opacity: 0;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* Hover glow */
        .hover-glow:hover {
            box-shadow: 0 0 20px rgba(255, 230, 0, 0.5);
            transition: 0.3s ease;
        }
    </style>

    <style>
        body {
            background: linear-gradient(125deg, #0d0d0d, #1f1f1f, #111827);
        }
    </style>

</head>
<body class="text-white fade-in">

    <nav class="backdrop-blur bg-gray-800/60 shadow-lg border-b border-gray-700">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold tracking-wide text-yellow-400">MOBA INFO</h1>

            <div class="space-x-6 text-lg">
                <a href="{{ route('home') }}" class="hover:text-yellow-300 transition">Home</a>
                <a href="{{ route('jadwal') }}" class="hover:text-yellow-300 transition">Jadwal</a>
                <a href="{{ route('tim') }}" class="hover:text-yellow-300 transition">Tim</a>
                <a href="{{ route('berita') }}" class="hover:text-yellow-300 transition">Berita</a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-6 py-8">
        @yield('content')
    </div>

</body>
</html>
