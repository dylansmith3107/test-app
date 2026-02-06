<?php

use Illuminate\Support\Facades\Route;
use App\Models\Comment;
use App\Models\FoodType;
use App\Models\Recipe;

Route::get('/', function () {
    return view('home');
});

Route::view('/form', 'form');

Route::post('/form', function () {
    Comment::create(['name' => request('name'), 'comment' => request('comment')]);
    return redirect('/comments');
});

Route::get('/comments', function () {
    $comments = Comment::all();

    return view('comments', compact('comments'));
});

Route::get('/food-type/{id}', function ($id) {
    $type = FoodType::findOrFail($id);
    $recipes = Recipe::where('food_type_id', $id)->get();
    return view('food-types', compact('type', 'recipes'));
});
