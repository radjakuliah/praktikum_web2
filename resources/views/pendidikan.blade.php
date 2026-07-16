@extends('layouts.app')

@section('title', $title)

@section('content')

<h2>Pendidikan</h2>

<p>Kampus : {{ $kampus }}</p>
<p>Program Studi : {{ $prodi }}</p>

@endsection