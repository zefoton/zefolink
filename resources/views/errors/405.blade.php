@extends('errors.layout', ['title' => 'Metode Tidak Diizinkan'])

@section('title', 'Metode Tidak Diizinkan')
@section('code', '405')
@section('heading', 'Permintaan tidak diizinkan')
@section('message', 'Metode yang dipakai tidak cocok dengan halaman ini. Kembali ke beranda dan coba lagi.')
@endsection
