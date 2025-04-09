<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoryType extends Model
{
    use HasFactory;
    public function Type(){ 
        return $this->hasMany(Type::class,'id','type_id');
    }
}
