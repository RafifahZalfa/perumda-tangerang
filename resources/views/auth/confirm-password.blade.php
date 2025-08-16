@extends('layouts.layout')

@section('title', 'Konfirmasi Password - Perumda Pasar Kota Tangerang')

@include('partials.accessibility')

@section('content')
<div class="max-w-md mx-auto mt-10 p-6 bg-white rounded-lg shadow-lg">
    <h2 class="text-center text-2xl font-bold mb-6">Konfirmasi Password</h2>
    <p class="text-sm text-gray-600 mb-4 text-center">
        Sebelum melanjutkan, silakan konfirmasi password Anda.
    </p>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <!-- Password -->
        <div class="mb-6">
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
            <input id="password" type="password" name="password" required
                class="w-full border border-gray-300 px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
            @error('password')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button 
            type="submit"
            class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 rounded-lg shadow-md transition duration-300"
        >
            <i class="fa-solid fa-key mr-2"></i> Konfirmasi
        </button>
    </form>
</div>
@endsection
