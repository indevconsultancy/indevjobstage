<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Scholarship extends Model
{
    use HasFactory;
	protected $guarded = [];
	// protected $fillable = [
        // 'scholarship_id', 'scholarship_name', 'eligibility','description','amount','source_url','responsible_id','status','created_at','updated_at'
    // ];
}
