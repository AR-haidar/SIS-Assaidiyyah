@extends('kepala-sekolah.layout')
@section('title', 'Profil Kepala Sekolah')
@section('page-class', 'ks-profile-page')
@section('content')
    @include('shared.profil-pendidik', [
        'headingClass' => 'ks-page-heading',
        'judul' => 'Profil Kepala Madrasah',
        'subjudul' => 'Identitas kepegawaian, jabatan, dan kontak resmi kepala madrasah.',
    ])
@endsection
