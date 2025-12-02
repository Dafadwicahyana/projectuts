@extends('layouts.app')

@section('content')
<h2 class="text-3xl font-bold mb-6 text-yellow-400">Berita Terbaru</h2>

<div class="space-y-6">
    @foreach ($berita as $b)
    <a href="{{ route('berita.detail', $b['id']) }}">
        <div class="bg-gray-800/70 p-6 rounded-xl shadow-xl border border-gray-700 hover:border-yellow-400 transition hover-glow fade-in">
            <img src="{{ $b['gambar'] }}" class="w-full h-56 object-cover rounded-lg mb-4">
            <p class="text-gray-400 text-sm">{{ $b['tanggal'] }}</p>
            <h3 class="text-2xl font-semibold mt-1 mb-3">{{ $b['judul'] }}</h3>
            <p class="text-gray-300">{{ Str::limit($b['isi'], 120) }}</p>
        </div>
    </a>
    @endforeach
</div>
@endsection
