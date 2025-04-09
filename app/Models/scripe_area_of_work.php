<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class scripe_area_of_work extends Model
{
    protected $table = 'scripe_area_of_work';
    protected $primaryKey = 'unique_ar_id';
    protected $fillable = ['id','ar_id'];
}
