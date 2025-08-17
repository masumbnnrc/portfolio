@extends('layout')

@section('title', 'Blog')
@section('content')
<h1>Blog</h1>
<div class="list">
    @foreach($posts as $post)
        <article class="card">
            <h3>{{ $post['title'] }}</h3>
            <small>{{ \Carbon\Carbon::parse($post['date'])->format('F j, Y') }}</small>
            <p>{{ $post['excerpt'] }}</p>
            <a class="btn btn-outline" href="#">Read more</a>
        </article>
    @endforeach
</div>
@endsection
