{{-- SEMENTARA: isi Dashboard Mahasiswa (Figma 11:110) dibuat di giliran halamannya. --}}
@extends('layouts.dashboard', ['role' => 'mahasiswa', 'active' => 'dashboard'])

@section('title', 'Dashboard')

@section('content')
    <h1 class="text-30 font-extrabold text-ink">Halo, {{ auth()->user()->name }}!</h1>
@endsection
