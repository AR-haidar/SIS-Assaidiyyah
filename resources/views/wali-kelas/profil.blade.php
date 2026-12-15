@extends('wali-kelas.layout')
@section('title', 'Profil Wali Kelas')
@section('page-class', 'wali-profile-page')
@section('content')
    @include('shared.profil-pendidik', [
        'headingClass' => 'wali-page-heading',
        'judul' => 'Profil Wali Kelas',
        'subjudul' => 'Identitas kepegawaian, kelas binaan, dan kontak resmi wali kelas.',
    ])
@endsection
