<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Topic;

class Post extends Model
{
    protected $table = 'Post';
    use SoftDeletes;
    public function topic()
{
    return $this->belongsTo(Topic::class, 'topic_id');
}
    
}


