<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Banner extends Model
{
    protected $table = 'Banner';
    use SoftDeletes;
  protected $fillable = [
        'name', 'image', 'description', 'status', 'created_by'
    ];
}
