<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'logo',
        'opinion',
        'sort_order',
    ];

    /**
     * Store/Upload Logo automatically when setting the attribute
     */
    public function setLogoAttribute($value)
    {
        if (request()->hasFile('logo')) {
            $file = request()->file('logo');
            // Generate a unique name: 1640935489_company.png
            $filename = time() . '_' . $file->getClientOriginalName();
            
            // Store in public/uploads/clients (ensure you symlink storage: php artisan storage:link)
            // Alternatively use 'public' disk config to save to storage/app/public
            $path = $file->storeAs('uploads/clients', $filename, 'public');
            
            $this->attributes['logo'] = $path;
        } elseif (!empty($value)) {
            // If it's just a string passed manually, keep it
            $this->attributes['logo'] = $value;
        }
    }
}