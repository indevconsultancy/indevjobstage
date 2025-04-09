<?php

namespace App\Models;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Story extends Model
{
    use HasFactory;
    // $timestamps = false;

    public function Author(){ 
        return $this->hasOne(Author::class,'id','author_id');
    }
    public function StoryType(){ 
        return $this->hasMany(StoryType::class,'story_id','id')->with('Type');
    }
    public function StoryTag(){ 
        return $this->hasMany(StoryTag::class,'story_id','id')->with('Tag');
    }
    public function getcreatedAtAttribute($value)
    {
        return Carbon::parse($value)->format('d-M-Y');
    }
}
