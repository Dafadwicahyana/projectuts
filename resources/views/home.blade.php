@extends('layouts.app')

@section('content')
<div class="text-center py-20">
    <h2 class="text-4xl font-extrabold mb-4 text-yellow-400">Selamat Datang di MOBA INFO</h2>
    <p class="text-gray-300 text-lg max-w-2xl mx-auto">
        Website penyedia informasi seputar jadwal pertandingan, daftar tim, dan berita terbaru dunia eSports MOBA.
    </p>

    <div class="mt-10 flex justify-center space-x-6">
        <a href="{{ route('jadwal') }}" class="px-6 py-3 bg-yellow-500 hover:bg-yellow-400 text-black rounded-lg font-bold shadow-md transition">
            Lihat Jadwal
        </a>
        <a href="{{ route('berita') }}" class="px-6 py-3 bg-gray-700 hover:bg-gray-600 rounded-lg font-bold shadow-md transition">
            Berita Terbaru
        </a>
    </div>
</div>
@endsection
