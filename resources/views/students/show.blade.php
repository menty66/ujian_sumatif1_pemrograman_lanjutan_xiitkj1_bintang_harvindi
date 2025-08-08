@extends('layouts.app')
 
@section('content')
    <a href="/students" class="text-blue-600 underline mb-4 inline-block">← Kembali</a>
    <div class="bg-white shadow p-6 rounded">
        <img src="{{ $student['foto'] }}" class="w-full h-60 object-cover rounded mb-4">
        <h2 class="text-2xl font-bold">{{ $student['nama'] }}</h2>
        <p>Username: {{ $student['username'] }}</p>
        <p>Kelas: {{ $student['kelas'] }}</p>
        <p>Hobi: {{ $student['hobi'] }}</p>
        <p class="mt-4 italic">"{{ $student['deskripsi'] }}"</p>
    </div>
@endsection