@extends('layouts.layout')

@section('title', 'Lupa Password - Perumda Pasar Kota Tangerang')

@include('partials.accessibility')

@section('content')
<div class="max-w-md mx-auto mt-10 p-6 bg-white rounded-lg shadow-lg">
    <h2 class="text-center text-2xl font-bold mb-6">Lupa Password</h2>

    @if (session('status'))
        <div class="mb-4 text-green-600 font-semibold">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email -->
        <div class="mb-4">
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Masukkan Email Anda</label>
            <input id="email" 
                   type="email" 
                   name="email" 
                   value="{{ old('email') }}" 
                   required
                   class="w-full border border-gray-300 px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
            @error('email')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Tombol Kirim Link Reset Password -->
        <button 
            type="submit"
            style="background-color: #3a6ea5;"
            class="w-full hover:[background-color:#325f8e] text-white font-semibold py-2 rounded-lg shadow-md transition duration-300 text-sm"
        >
            <span class="inline-flex items-center justify-center gap-2">
                <i class="fa-solid fa-envelope-circle-check"></i>
                <span> Reset Password</span>
            </span>
        </button>
    </form>

    <div class="mt-4 text-sm text-center">
        Kembali? <a href="{{ route('login') }}" class="text-[#3a6ea5] hover:underline">Login </a>
    </div>
</div>
@endsection