@extends('layouts.webapp')

@section('content')

    @include('partials.stats')

    @include('partials.announcements', ['posts' => $posts])

@endsection
