<?php

namespace App\Http\Requests\Concerns;

use Closure;

/**
 * Validation for the optional Arabic ("_ar") and Chinese ("_zh") copies of translatable fields.
 */
trait ValidatesTranslations
{
    /**
     * @var array<string, string>
     */
    private const TRANSLATION_LOCALE_LABELS = [
        'ar' => 'بالعربية',
        'zh' => 'بالصينية',
    ];

    /**
     * @param  array<string, int>  $fields  Text fields mapped to their maximum length.
     * @param  array<string, int>  $listFields  List fields mapped to the maximum length of each item.
     * @return array<string, list<string|Closure>>
     */
    protected function translationRules(array $fields, array $listFields = []): array
    {
        $rules = [];

        foreach (array_keys(self::TRANSLATION_LOCALE_LABELS) as $locale) {
            foreach ($fields as $field => $maxLength) {
                $rules["{$field}_{$locale}"] = ['nullable', 'string', "max:{$maxLength}"];
            }

            foreach ($listFields as $field => $maxLength) {
                $rules["{$field}_{$locale}"] = ['nullable', 'array', 'max:30', $this->hasEnglishItemForEachTranslation($field)];
                $rules["{$field}_{$locale}.*"] = ['nullable', 'string', "max:{$maxLength}"];
            }
        }

        return $rules;
    }

    /**
     * Drops the empty rows at the end of translated lists. Empty rows in between are kept,
     * so each translation stays aligned with its English item.
     *
     * @param  list<string>  $listFields
     */
    protected function trimTranslatedLists(array $listFields): void
    {
        $normalized = [];

        foreach (array_keys(self::TRANSLATION_LOCALE_LABELS) as $locale) {
            foreach ($listFields as $field) {
                $key = "{$field}_{$locale}";
                $items = $this->input($key);

                if (! is_array($items)) {
                    continue;
                }

                $items = array_values($items);

                while ($items !== [] && blank(end($items))) {
                    array_pop($items);
                }

                $normalized[$key] = $items === [] ? null : $items;
            }
        }

        $this->merge($normalized);
    }

    /**
     * A translated item without an English item at the same position would never be shown.
     */
    private function hasEnglishItemForEachTranslation(string $field): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail) use ($field): void {
            $englishItems = $this->input($field);

            if (is_array($value) && is_array($englishItems) && count($value) > count($englishItems)) {
                $fail('عدد عناصر :attribute أكبر من عدد العناصر الإنجليزية. أضف العنصر بالإنجليزية أولًا أو احذف الزائد.');
            }
        };
    }

    /**
     * @param  array<string, string>  $labels  Field names mapped to their Arabic label.
     * @return array<string, string>
     */
    protected function translationAttributeNames(array $labels): array
    {
        $attributes = [];

        foreach (self::TRANSLATION_LOCALE_LABELS as $locale => $localeLabel) {
            foreach ($labels as $field => $label) {
                $attributes["{$field}_{$locale}"] = "{$label} ({$localeLabel})";
                $attributes["{$field}_{$locale}.*"] = "{$label} ({$localeLabel})";
            }
        }

        return $attributes;
    }
}
