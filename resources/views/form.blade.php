@extends('layouts.app')

@section('content')
    <h2>Add comment</h2>
    <form method="POST" action="/form">
        @csrf
        <label>Name: </label>
        <input type="text" name="name" required />
        <label>Comment: </label>
        <input type="text" name="comment" required />
        <button type="submit">Submit</button>
    </form>
@endsection