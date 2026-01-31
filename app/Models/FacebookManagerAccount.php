<?php

namespace App\Models;

use App\Traits\HasCommonAtributes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FacebookManagerAccount extends Model
{
    use HasFactory, HasCommonAtributes;

    protected $guarded = ['id'];

    public function channels()
    {
        return $this->hasMany(PublisherChannel::class, 'manager_account_id');
    }
}
