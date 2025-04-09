<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoryJobpost extends Model
{
    use HasFactory;
    public function Job(){ 
        return $this->hasMany(Jobpost::class,'id','job_id');
    }
    public function Category(){ 
        return $this->hasMany(Category::class,'id','category_id');
    }
}
