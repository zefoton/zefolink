@extends('errors.layout', ['title' => 'Terlalu Banyak Permintaan'])

@section('title', 'Terlalu Banyak Permintaan')
@section('code', '429')
@section('heading', 'Terlalu banyak permintaan')
@section('message', 'Kamu mengirim permintaan terlalu cepat. Tunggu sebentar, lalu coba lagi.')
