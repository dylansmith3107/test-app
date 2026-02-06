@extends('layouts.app')

@section('content')
    <h2>{{$type->food_type_name}} recipes</h2>
    @foreach ($recipes as $recipe)
    <div>
        <h3>{{ $recipe->title }}</h3>
        <p>By {{ $recipe->author }}</p>
    </div>
    @endforeach
@endsection 