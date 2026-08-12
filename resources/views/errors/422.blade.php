@extends('errors.layout', ['title' => 'Data Tidak Valid'])

@section('title', 'Data Tidak Valid')
@section('code', '422')
@section('heading', 'Isian tidak bisa diproses')
@section('message', 'Ada data yang tidak lengkap atau tidak valid. Periksa kembali isianmu lalu coba lagi.')
@endsection
