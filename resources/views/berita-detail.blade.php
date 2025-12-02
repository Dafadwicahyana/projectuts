@extends('layouts.app')

@section('content')

<div class="max-w-3xl mx-auto fade-in">

    <img src="{{ $data['gambar'] }}" class="w-full h-72 object-cover rounded-xl shadow-lg mb-6 hover-glow">

    <p class="text-gray-400 text-sm">{{ $data['tanggal'] }}</p>

    <h1 class="text-4xl font-bold text-yellow-400 mt-2 mb-4">
        {{ $data['judul'] }}
    </h1>

    <p class="text-gray-300 leading-relaxed text-lg">
        {{ $data['isi'] }}
    </p>

    <a href="{{ route('berita') }}" 
       class="inline-block mt-8 px-6 py-3 bg-yellow-500 text-black rounded-lg shadow-lg hover:bg-yellow-400 transition">
        Kembali ke Berita
    </a>

</div>

@endsection
