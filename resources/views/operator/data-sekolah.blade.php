@extends('operator.layout')
@section('title', 'Kelola Data Sekolah')
@section('page-class', 'ks-school-page operator-school-page')
@section('content')
    @include('shared.data-sekolah-editor', [
        'formAction' => route('operator.sekolah.update'),
        'visiMisiAction' => route('operator.visi-misi.update'),
        'urlBerkasSk' => null,
    ])
@endsection
