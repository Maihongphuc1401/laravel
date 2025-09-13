<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Orderdetail extends Model
{
    protected $table = 'Oderdetail';
    use SoftDeletes;
}
