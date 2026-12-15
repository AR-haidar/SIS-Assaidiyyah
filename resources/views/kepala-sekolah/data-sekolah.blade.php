@extends('kepala-sekolah.layout')
@section('title', 'Data Sekolah')
@section('page-class', 'ks-school-page')
@section('content')
    @include('shared.data-sekolah-editor', [
        'formAction' => route('kepala.sekolah.update'),
        'visiMisiAction' => route('kepala.visi-misi.update'),
        'urlBerkasSk' => $sekolah?->skBerkas && \Illuminate\Support\Facades\Route::has('kepala.sekolah.berkas')
            ? route('kepala.sekolah.berkas')
            : null,
    ])
@endsection
