<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Topic extends Model
{
    protected $table = 'Topic';
    protected $fillable = ['name', 'slug', 'status'];

    use SoftDeletes;
    
    
}
