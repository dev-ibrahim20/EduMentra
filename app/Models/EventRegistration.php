<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'event_id',
    'name',
    'whatsapp_number',
    'count',
    'nationality',
    'notes',
    'event_price_snapshot',
    'cost',
])]
class EventRegistration extends Model
{
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public static function calculateCost(string $unitPrice, int $count): string
    {
        [$whole, $fraction] = array_pad(explode('.', $unitPrice, 2), 2, '0');
        $unitPriceInCents = ((int) $whole * 100) + (int) str_pad(substr($fraction, 0, 2), 2, '0');
        $totalCostInCents = $unitPriceInCents * $count;

        return intdiv($totalCostInCents, 100).'.'.str_pad(
            (string) ($totalCostInCents % 100),
            2,
            '0',
            STR_PAD_LEFT,
        );
    }

    protected function casts(): array
    {
        return [
            'count' => 'integer',
            'event_price_snapshot' => 'decimal:2',
            'cost' => 'decimal:2',
        ];
    }
}
