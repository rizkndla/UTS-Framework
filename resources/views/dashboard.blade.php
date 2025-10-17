@extends('utama')

@section('judul-menu', 'Dashboard')

@section('isi-menu')
    <div class="card">
        <h2>Halo, {{ Auth::user()->name ?? 'Pengguna' }} 👋</h2>
        <p>Selamat datang di Dashboard aplikasi FlashMessage!</p>
        <p class="text-sm text-gray-600 mt-2">You're logged in!</p>
    </div>
@endsection