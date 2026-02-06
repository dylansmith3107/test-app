<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $table = 'laravel_comments';

    protected $fillable = ['name', 'comment'];

    public $timestamps = false;
}
