<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Settings extends Model
{
    protected $table = 'settings';

    protected $fillable = [
        'site_logo',
        'original_filename',
    ];

    public $timestamps = false; // SQLite simple, pas de created_at/updated_at
}
