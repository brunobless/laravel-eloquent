<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    // MassAssinable definieren
    // Das erlaubt im Contoller "$post = Post::create($request->input());"
    public $fillable = ['comment'];

    // Relation: Ein "Comment" gehört zu einem "Post"
    public function post() {
        return $this->belongsTo(Post::class);
    }
}
