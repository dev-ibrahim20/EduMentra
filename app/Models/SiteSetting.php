<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'video',
    'address',
    'phone',
    'gmail',
    'whatsapp_number',
])]
class SiteSetting extends Model
{
    protected $attributes = [
        'setting_key' => 'general',
    ];
}
