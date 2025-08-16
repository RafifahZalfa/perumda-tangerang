@extends('layouts.layout')

@section('title', 'Register - Perumda Pasar Kota Tangerang')

@include('partials.accessibility')

@section('content')
<div class="max-w-md mx-auto mt-10 p-6 bg-white rounded-lg shadow-lg">
    <h2 class="text-center text-2xl font-bold mb-6">Registrasi</h2>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
            <input id="name" 
                   type="text" 
                   name="name" 
                   value="{{ old('name') }}" 
                   required 
                   autofocus
                   class="w-full border border-gray-300 px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 text-sm">
            @error('name')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email -->
        <div class="mb-4">
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input id="email" 
                   type="email" 
                   name="email" 
                   value="{{ old('email') }}" 
                   required
                   class="w-full border border-gray-300 px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 text-sm">
            @error('email')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

<!-- PASSWORD -->
<div class="mb-4">
    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
    <div class="relative">
        <input id="password" 
               type="password" 
               name="password" 
               required
               class="w-full border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 
                      text-sm py-2 pl-3 pr-12" /> {{-- ✅ padding kanan disediakan agar tidak ketabrak ikon --}}
        
        <button type="button" id="togglePassword"
                class="absolute top-0 bottom-0 right-0 px-3 flex items-center text-gray-500 focus:outline-none">
            <i class="fa-solid fa-eye"></i>
        </button>
    </div>
</div>

<!-- KONFIRMASI PASSWORD -->
<div class="mb-6">
    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
    <div class="relative">
        <input id="password_confirmation" 
               type="password" 
               name="password_confirmation" 
               required
               class="w-full border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 
                      text-sm py-2 pl-3 pr-12" />
        
        <button type="button" id="toggleConfirmPassword"
                class="absolute top-0 bottom-0 right-0 px-3 flex items-center text-gray-500 focus:outline-none">
            <i class="fa-solid fa-eye"></i>
        </button>
    </div>
</div>


        <!-- Tombol Register -->
        <button 
            type="submit"
            style="background-color: #3a6ea5;"
            class="w-full hover:[background-color:#325f8e] text-white font-semibold py-2 rounded-lg shadow-md transition duration-300 text-sm"
        > 
            <span class="inline-flex items-center justify-center gap-2">
                <i class="fa-solid fa-user-plus"></i>
                <span>Daftar</span>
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

    <!-- Sudah punya akun? -->
    <div class="mt-4 text-sm text-center">
        Sudah punya akun? <a href="{{ route('login') }}" class="text-[#3a6ea5] hover:underline">Login di sini</a>
    </div>
</div>

<!-- JS Toggle Password Visibility -->
<script>
    const togglePassword = document.getElementById("togglePassword");
    const passwordField = document.getElementById("password");

    const toggleConfirmPassword = document.getElementById("toggleConfirmPassword");
    const confirmPasswordField = document.getElementById("password_confirmation");

    // Password toggle
    togglePassword.addEventListener("click", function () {
        const icon = this.querySelector("i");
        const isHidden = passwordField.type === "password";

        passwordField.type = isHidden ? "text" : "password";
        icon.classList.toggle("fa-eye", !isHidden);
        icon.classList.toggle("fa-eye-slash", isHidden);
    });

    // Confirm password toggle
    toggleConfirmPassword.addEventListener("click", function () {
        const icon = this.querySelector("i");
        const isHidden = confirmPasswordField.type === "password";

        confirmPasswordField.type = isHidden ? "text" : "password";
        icon.classList.toggle("fa-eye", !isHidden);
        icon.classList.toggle("fa-eye-slash", isHidden);
    });
</script>
@endsection