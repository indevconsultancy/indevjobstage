<?php

namespace App\Models;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
class Funding extends Model
{
    use Sluggable;
    use HasFactory;
    protected $fillable = [
        'title', 'agency_id', 'description', 'theme_id', 'work_id', 'closing_date', 'added_by', 'is_paid', 'tender_source_id','user_id'
    ];
    protected $guarded = [];
    public function sluggable(): array
    {
    return [
        'slug' => [
            'source' => 'title'
        ]
    ];
}
    public function CountryFunding(){ 
        return $this->hasMany(CountryFunding::class,'funding_id','id');
    }
    public function CountryFundingCountry(){ 
        return $this->CountryFunding()->with('Country');  
    }
    public function Agency(){ 
        return $this->hasOne(Agency::class,'id','agency_id');
    }
    public function Theme(){ 
        return $this->hasOne(Theme::class,'id','theme_id');
    }
    public function Work(){ 
        return $this->hasOne(Work::class,'id','work_id');
    }
    public function CategoryFunding(){ 
        return $this->hasMany(CategoryFunding::class,'funding_id','id');
    }
    public function FundingSector(){ 
        return $this->hasMany(FundingSector::class,'funding_id','id');
    }
    public function FundingState(){ 
        return $this->hasMany(FundingState::class,'funding_id','id');
    }
    public function FundingSectorSector(){ 
        return $this->FundingSector()->with('Sector');  
    }
    public function getclosingDateAttribute($value)
    {
        return Carbon::parse($value)->format('d-m-Y');
    }
}
