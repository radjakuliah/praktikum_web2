@extends('layouts.app')

@section('title', $title)

@section('content')

<h2>Profil</h2>

<p>Nama : {{ $nama }}</p>
<p>NPM : {{ $npm }}</p>

@endsection