<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name',
    'name_en',
    'name_ar',
    'name_zh',
    'short_description',
    'short_description_en',
    'short_description_ar',
    'short_description_zh',
    'reading_time',
    'picture',
    'detailed_description',
    'detailed_description_en',
    'detailed_description_ar',
    'detailed_description_zh',
    'tag_one',
    'tag_one_en',
    'tag_one_ar',
    'tag_one_zh',
    'tag_two',
    'tag_two_en',
    'tag_two_ar',
    'tag_two_zh',
    'title',
])]
class Blog extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'title' => 'array',
            'reading_time' => 'integer',
        ];
    }
}
