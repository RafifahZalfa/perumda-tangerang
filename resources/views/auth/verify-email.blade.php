@extends('layouts.layout')

@section('title', 'Verifikasi Email - Perumda Pasar Kota Tangerang')

@include('partials.accessibility')

@section('content')
<div class="max-w-md mx-auto mt-10 p-6 bg-white rounded-lg shadow-lg text-center">
    <h2 class="text-2xl font-bold mb-4">Verifikasi Email Anda</h2>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 text-green-600 font-semibold">
            Link verifikasi baru telah dikirim ke email Anda.
        </div>
    @endif

    <p class="text-sm text-gray-600 mb-4">
        Sebelum melanjutkan, mohon cek email Anda untuk link verifikasi.
        Jika belum menerima email,
        klik tombol di bawah untuk mengirim ulang.
    </p>

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button
            type="submit"
            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg shadow-md transition duration-300"
        >
            <i class="fa-solid fa-paper-plane mr-2"></i> Kirim Ulang Email Verifikasi
        </button>
    </form>

    <form method="POST" action="{{ route('logout') }}" class="mt-4">
        @csrf
        <button
            type="submit"
            class="w-full bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 rounded-lg transition duration-300"
        >
            Logout
        </button>
    </form>
</div>
@endsection
