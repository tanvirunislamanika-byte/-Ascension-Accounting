<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $table = 'services';

    protected $fillable = [
        'logo',
        'service_name',
        'description',
        'link',
        'status',
        'sort_order',
    ];
}
