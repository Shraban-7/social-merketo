<?php

namespace App\Models;

use App\Traits\HasCommonAtributes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContentCategory extends Model
{
    use HasFactory, HasCommonAtributes;

    protected $guarded = ['id'];
}
