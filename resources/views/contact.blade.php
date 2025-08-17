@extends('layout')

@section('title', 'Contact')
@section('content')
<h1>Contact</h1>
<form id="contact-form" class="form">
    @csrf
    <label>
        Name
        <input type="text" name="name" placeholder="Your name" required>
    </label>
    <label>
        Email
        <input type="email" name="email" placeholder="you@example.com" required>
    </label>
    <label>
        Message
        <textarea name="message" rows="5" placeholder="Your message"></textarea>
    </label>
    <button class="btn" type="submit">Send</button>
    
</form>
@endsection
