@extends('layout')

@section('title', 'About')
@section('content')
<h1>About Me</h1>
<p>{{ $bio }}</p>
<div class="card">
    <h3>Skills</h3>
    <ul class="tags">
        <li>Laravel</li>
        <li>PHP</li>
        <li>MySQL</li>
        <li>Blade</li>
        <li>Tailwind/CSS</li>
    </ul>
</div>
@endsection
