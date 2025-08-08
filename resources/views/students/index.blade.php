@extends('layouts.app')
 
@section('content')
    <h1 class="text-3xl font-bold mb-6">Daftar Siswa</h1>
 
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach ($students as $student)
            <div class="bg-white shadow rounded p-4 flex items-center gap-4">
                <img src="{{ $student['foto'] }}" alt="Foto {{ $student['nama'] }}" class="w-14 h-14 rounded-full object-cover">
                <div>
                    <h2 class="text-lg font-semibold">{{ $student['nama'] }}</h2>
                    <p class="text-sm text-gray-500">@{{ $student['username'] }}</p>
                    <p class="text-sm mt-1">{{ $student['deskripsi'] }}</p>
                </div>
            </div>
        @endforeach
    </div>
@endsection
 
 