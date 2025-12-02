@extends('layouts.app')

@section('content')
<h2 class="text-3xl font-bold mb-6 text-yellow-400">Jadwal Pertandingan</h2>

<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach ($jadwal as $j)
    <div class="bg-gray-800/70 p-6 rounded-xl shadow-lg border border-gray-700 hover:border-yellow-400 transition">
        <p class="text-gray-300 text-sm">{{ $j['tanggal'] }}</p>
        <h3 class="text-xl font-bold mt-2 mb-3">{{ $j['tim1'] }} <span class="text-yellow-400">vs</span> {{ $j['tim2'] }}</h3>
        <p class="text-gray-400">Jam: {{ $j['jam'] }}</p>
    </div>
    @endforeach
</div>
@endsection
