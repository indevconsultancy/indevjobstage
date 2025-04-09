<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class area_of_work extends Model
{
    protected $table = 'area_of_work';
    protected $primaryKey = 'ar_id';
    protected $fillable = ['area_name'];
}
