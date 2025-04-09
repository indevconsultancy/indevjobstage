<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class scribe_state extends Model
{
    protected $table = 'scribe_state';
    protected $primaryKey = 'scribe_state_id';
    protected $fillable = ['id','state_id'];
}
