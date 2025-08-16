@extends('layouts.layout')

@section('title', 'Login - Perumda Pasar Kota Tangerang')

@include('partials.accessibility')

@section('content')
<div class="max-w-md mx-auto mt-10 p-6 bg-white rounded-lg shadow-lg">
    <h2 class="text-center text-2xl font-bold mb-6">Login</h2>
    
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <!-- Email -->
        <div class="mb-4">
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input id="email" 
                type="email" 
                name="email" 
                value="{{ old('email') }}" 
                required 
                autofocus
                class="w-full border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 text-sm py-2 pl-3 pr-3">
            @error('email')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

<!-- Password dengan icon DI DALAM input -->
<div class="mb-4">
    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
    <div class="relative">
    <input
        id="password"
        type="password"
        name="password"
        required
        class="w-full border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 
               text-sm py-2 pl-3 pr-12"
    >
    <button type="button" id="togglePassword"
            class="absolute top-0 bottom-0 right-0 px-3 flex items-center text-gray-500 focus:outline-none">
        <i class="fa-solid fa-eye"></i>
    </button>
</div>
    @error('password')
        <p class="text-red-600 text-sx mt-1">{{ $message }}</p>
    @enderror
</div>

        <!-- Remember Me -->
        <div class="mb-6">
            <label class="inline-flex items-center">
                <input type="checkbox" name="remember" class="mr-2">
                <span class="text-sm text-gray-700">Ingat Saya</span>
            </label>
        </div>

        <!-- Tombol Login -->
        <button 
            type="submit"
            style="background-color: #3a6ea5;"
            class="w-full hover:[background-color:#325f8e] text-white font-semibold py-2 rounded-lg shadow-md transition duration-300 text-sm"
        > 
            <span class="inline-flex items-center justify-center gap-2">
                <i class="fa-solid fa-right-to-bracket"></i>
                <span>Masuk</span>
            </span>
        </button>
    </form>

    <!-- Tombol Login dengan Google -->
    <div class="mt-3">
        <a href="{{ route('google.redirect') }}"
           class="flex items-center justify-center gap-3 w-full bg-white border border-gray-300 hover:bg-gray-100 text-gray-800 font-semibold py-2 rounded-lg shadow transition duration-300 text-sm"
        >
            <img src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google Icon" class="w-5 h-5">
            <span>Login dengan Google</span>
        </a>
    </div>

    <!-- Link Tambahan -->
    <div class="mt-4 flex justify-between text-sm">
        <a href="{{ route('password.request') }}" class="text-[#3a6ea5] hover:underline">Lupa Password?</a>
        <a href="{{ route('register') }}" class="text-[#3a6ea5] hover:underline">Registrasi</a>
    </div>
</div>

<!-- JS untuk Toggle Password -->
<script>
    const passwordField = document.getElementById("password");
    const togglePassword = document.getElementById("togglePassword");

    togglePassword.addEventListener("click", function () {
        const icon = this.querySelector("i");
        const isHidden = passwordField.type === "password";

        passwordField.type = isHidden ? "text" : "password";
        icon.classList.toggle("fa-eye", !isHidden);
        icon.classList.toggle("fa-eye-slash", isHidden);
    });
</script>
@endsection