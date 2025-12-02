@extends('layouts.app')

@section('content')
<h2 class="text-3xl font-bold mb-6 text-yellow-400">Daftar Tim</h2>

<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach ($tim as $t)
    <div class="bg-gray-800/60 p-5 rounded-xl shadow-lg border border-gray-700 hover:bg-gray-700/60 hover-glow transition fade-in">
        <img src="{{ $t['logo'] }}" class="w-20 h-20 object-contain mx-auto mb-4">
        <h3 class="text-2xl font-bold mb-2 text-center">{{ $t['nama'] }}</h3>
        <p class="text-gray-400 text-center">Asal: {{ $t['kota'] }}</p>
    </div>
    @endforeach
</div>
@endsection
