<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceDetail extends Model
{
    protected $table = 'service_details';

    protected $fillable = [
        'service_id',
        'page_title',
        'top_intro_text',
        'content_heading',
        'details_content',
        'image',
        'status',
    ];

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
