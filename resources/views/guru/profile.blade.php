@extends('guru.layout')
@section('title', 'Profil Guru')
@section('page-class', 'guru-profile-page')
@section('content')
    @include('shared.profil-pendidik', [
        'headingClass' => 'guru-page-heading',
        'judul' => 'Profil',
        'subjudul' => 'Identitas kepegawaian dan kontak resmi pendidik.',
    ])
@endsection
