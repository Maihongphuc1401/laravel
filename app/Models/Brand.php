<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Brand extends Model
{
    use HasFactory;
    protected $table = 'Brand';
    use SoftDeletes;
   protected $fillable = [
   'name',
        'image',
        'status',
        '_token',
    'created_by',   // thêm
    'updated_by',   // thêm
];}
