<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use SoftDeletes;

    // MassAssinable definieren
    // Das erlaubt im Contoller "$post = Post::create($request->input());"
    public $fillable = ['title', 'content'];

    // Relation: Ein "Post" kann viele "comments" haben
    public function comments() {
        return $this->hasMany(Comment::class);
    }
}
