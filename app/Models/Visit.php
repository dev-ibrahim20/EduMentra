<?php

namespace App\Models;

use Database\Factories\VisitFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'visitor_hash',
    'ip_hash',
    'visited_on',
    'path',
    'referrer',
    'referrer_host',
    'utm_source',
    'utm_medium',
    'utm_campaign',
    'source',
    'user_agent',
])]
class Visit extends Model
{
    /** @use HasFactory<VisitFactory> */
    use HasFactory;

    public const SourceFacebook = 'facebook';

    public const SourceInstagram = 'instagram';

    public const SourceGoogle = 'google';

    public const SourceDirect = 'direct';

    public const SourceOther = 'other';
}
