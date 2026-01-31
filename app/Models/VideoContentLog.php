<?php

namespace App\Models;

use App\Traits\HasCommonAtributes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VideoContentLog extends Model
{
    use HasFactory, HasCommonAtributes;

    protected $guarded = ['id'];

    public function video_content(): BelongsTo
    {
        return $this->belongsTo(VideoContent::class);
    }
}
