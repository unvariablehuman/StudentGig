{{-- SEMENTARA: isi Dashboard HR (Figma 11:113) dibuat di giliran halamannya. --}}
@extends('layouts.dashboard', ['role' => 'perusahaan', 'active' => 'dashboard'])

@section('title', 'Dashboard')

@section('content')
    <h1 class="text-30 font-extrabold text-ink">Selamat datang, {{ auth()->user()->name }}.</h1>
@endsection
