<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\HtmlString;

#[Fillable([
    'items',
    'program_id',
])]
class LearningAction extends Model
{
    /**
     * The keys of each item: the English title and description, and their Arabic and Chinese copies.
     *
     * @var list<string>
     */
    public const ITEM_FIELDS = ['title', 'title_ar', 'title_zh', 'description', 'description_ar', 'description_zh'];

    protected $table = 'learning_action';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'items' => 'json:unicode',
        ];
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    /**
     * The data-en / data-ar / data-zh attributes of an item's title or description for the website
     * language switcher. An empty translation falls back to the English text.
     *
     * @param  array<string, string|null>  $item
     */
    public static function itemTranslationAttributes(array $item, string $field): HtmlString
    {
        $english = (string) ($item[$field] ?? '');

        return Program::translationDataAttributes([
            'en' => $english,
            'ar' => filled($item[$field.'_ar'] ?? null) ? (string) $item[$field.'_ar'] : $english,
            'zh' => filled($item[$field.'_zh'] ?? null) ? (string) $item[$field.'_zh'] : $english,
        ]);
    }
}
