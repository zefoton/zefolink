@extends('errors.layout', ['title' => 'Terjadi Kesalahan'])

@section('title', 'Kesalahan Server')
@section('code', '500')
@section('heading', 'Ada yang bermasalah di sisi kami')
@section('message', 'Kesalahan ini sudah tercatat dan sedang kami tangani. Coba muat ulang beberapa saat lagi.')
