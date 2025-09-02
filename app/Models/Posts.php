<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Comments;

class Posts extends Model
{
    use HasFactory;

    protected $table = 'posts';

    protected $fillable = [
        "title",
        "content",
        "user_id"
    ];
    //
    public function comments()
    {
        return $this->hasMany(Comments::class, 'post_id');
    }
}
