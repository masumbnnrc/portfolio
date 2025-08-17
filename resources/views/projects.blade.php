@extends('layout')

@section('title', 'Projects')
@section('content')
<h1>Projects</h1>
<div class="grid">
    @foreach($projects as $project)
        <div class="card">
            <h3>{{ $project['title'] }}</h3>
            <p>{{ $project['description'] }}</p>
            <ul class="tags">
                @foreach($project['tags'] as $tag)
                    <li>{{ $tag }}</li>
                @endforeach
            </ul>
            <a class="btn btn-outline" href="{{ $project['link'] }}">View</a>
        </div>
    @endforeach
</div>
@endsection
