@extends('errors.layout', ['title' => 'Halaman Tidak Ditemukan'])

@section('title', 'Tidak Ditemukan')
@section('code', '404')
@section('heading', 'Link ini tidak ada')
@section('message', 'Tautan yang kamu buka salah ketik, sudah dihapus, atau memang belum pernah dibuat.')

@section('secondary')
    <a href="{{ url('/report') }}" class="btn btn-ghost">Laporkan masalah</a>
@endsection
