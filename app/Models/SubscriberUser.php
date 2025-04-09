<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriberUser extends Model
{
  protected $table = 'subscriber_users';
  protected $primaryKey = 'id';
  protected $fillable = ['suscriber_id','job_status','funding_status'];
}
