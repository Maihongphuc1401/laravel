<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Menu extends Model
{
    protected $table = 'Menu';
    use SoftDeletes;
    protected $fillable = [
    'name',
    'link',
    'status',
    'created_by',   // thêm
    'updated_by',   // thêm
];

}
