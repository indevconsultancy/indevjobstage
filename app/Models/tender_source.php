<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tender_source extends Model
{
    protected $table = 'tender_source';
    protected $primaryKey = 'tender_source_id ';
    protected $fillable = ['tender_source_name', 'tender_source_description', 'tender_source_url','tender_source_user_id','tender_source_password','status'];
}
