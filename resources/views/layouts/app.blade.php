<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Penanganan Medis Rumah Sakit</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
    <nav class="bg-blue-600 text-white shadow-md mb-6 p-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">RS Sehat Sejahtera - Penanganan Medis</h1>
            <a href="{{ route('medical-records.index') }}" class="hover:underline">Daftar Rekam Medis</a>
        </div>
    </nav>

    <div class="container mx-auto px-4">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>