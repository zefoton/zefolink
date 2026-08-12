@extends('errors.layout', ['title' => 'Akses Ditolak'])

@section('title', 'Akses Ditolak')
@section('code', '403')
@section('heading', 'Kamu tidak punya akses ke halaman ini')
@section('message', 'Halaman ini dibatasi. Kalau menurutmu ini keliru, masuk dengan akun yang benar lalu coba lagi.')
