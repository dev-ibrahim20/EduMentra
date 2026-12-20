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

    /**
     * The WhatsApp number in the format wa.me links need: digits only, starting with the country code.
     * Egyptian mobile numbers saved in their local form (01xxxxxxxxx) get the country code added.
     */
    public function whatsappLinkNumber(): ?string
    {
        $digits = preg_replace('/^00/', '', preg_replace('/\D+/', '', (string) $this->whatsapp_number));

        if (preg_match('/^01\d{9}$/', $digits) === 1) {
            return '2'.$digits;
        }

        return $digits !== '' ? $digits : null;
    }
}
