@extends('layouts.app')

@section('content')
   @foreach ($comments as $comment)
       <div>
        <p>{{ $comment->name }} says...</p>
        <p>{{$comment->comment}}</p>
       </div>
   @endforeach 
@endsection