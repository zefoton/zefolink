@extends('errors.layout', ['title' => 'Perlu Masuk'])

@section('title', 'Perlu Masuk')
@section('code', '401')
@section('heading', 'Kamu harus masuk dulu')
@section('message', 'Halaman ini membutuhkan autentikasi. Masuk dengan akunmu, lalu coba lagi.')

@section('secondary')
    <a href="{{ url('/login') }}" class="btn btn-ghost">Masuk</a>
@endsection
