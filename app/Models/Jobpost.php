<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Jobpost extends Model
{
    use Sluggable;
    use HasFactory;
    protected $guarded = [];
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title'
            ]
        ];
    }
    public function CategoryJobpost()
    {
        return $this->hasMany(CategoryJobpost::class, 'job_id', 'id');
    }

    public function Country()
    {
        return $this->hasOne(Country::class, 'id', 'country_id');
    }
    public function State()
    {
        return $this->hasOne(State::class, 'id', 'state_id');
    }
    public function Jobposition()
    {
        return $this->hasOne(Jobposition::class, 'id', 'jobposition_id');
    }

    public function Experiance()
    {
        return $this->hasOne(Experiance::class, 'id', 'experiance_id');
    }
    public function Organization()
    {
        return $this->hasOne(Organization::class, 'id', 'organisation_id');
    }
    public function CategoryJobpostCategory()
    {
        return $this->CategoryJobpost()->with('Category');
    }
    public function getclosingDateAttribute($value)
    {
        return Carbon::parse($value)->format('d-m-Y');
    }
}
