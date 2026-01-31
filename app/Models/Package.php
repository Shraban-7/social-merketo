<?php

namespace App\Models;

use App\Traits\HasCommonAtributes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory, HasCommonAtributes;

    protected $guarded = ['id'];

    public function getFeatureListAttribute()
    {
        return json_decode($this->features);
    }
}
