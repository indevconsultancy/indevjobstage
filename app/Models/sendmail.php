<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sendmail extends Model
{
    protected $table = 'send_email';
    protected $primaryKey = 'id';
    protected $fillable = ['email_id', 'otp', 'your_name', 'organization_name', 'area_of_work', 'country_id', 'state_id', 'alert_type'];
}
