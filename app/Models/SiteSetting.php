<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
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
    use HasTranslations;

    /**
     * @return list<string>
     */
    public static function translatableAttributes(): array
    {
        return ['address'];
    }

    protected $attributes = [
        'setting_key' => 'general',
    ];
}
