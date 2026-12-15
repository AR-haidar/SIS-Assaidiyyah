@extends('operator.layout')
@section('title', 'Profil Operator')
@section('page-class', 'operator-profile-page')
@section('content')
    @include('shared.profil-pendidik', [
        'headingClass' => 'op-page-heading',
        'judul' => 'Profil Operator',
        'subjudul' => 'Identitas kepegawaian, penugasan, dan kontak resmi operator tata usaha.',
    ])
@endsection
