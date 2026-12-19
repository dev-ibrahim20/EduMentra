<?php

namespace App\Http\Requests\Concerns;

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
     * @return array<string, list<string>>
     */
    protected function translationRules(array $fields, array $listFields = []): array
    {
        $rules = [];

        foreach (array_keys(self::TRANSLATION_LOCALE_LABELS) as $locale) {
            foreach ($fields as $field => $maxLength) {
                $rules["{$field}_{$locale}"] = ['nullable', 'string', "max:{$maxLength}"];
            }

            foreach ($listFields as $field => $maxLength) {
                $rules["{$field}_{$locale}"] = ['nullable', 'array', 'max:30'];
                $rules["{$field}_{$locale}.*"] = ['nullable', 'string', "max:{$maxLength}"];
            }
        }

        return $rules;
    }

    /**
     * Turns the one-item-per-line textareas of translated list fields into arrays,
     * keeping blank lines and "-" lines as empty items so each translation stays aligned
     * with its English item (a leading blank line is trimmed by the TrimStrings middleware).
     *
     * @param  list<string>  $listFields
     */
    protected function splitTranslatedLists(array $listFields): void
    {
        $normalized = [];

        foreach (array_keys(self::TRANSLATION_LOCALE_LABELS) as $locale) {
            foreach ($listFields as $field) {
                $key = "{$field}_{$locale}";
                $value = $this->input($key);

                if (! is_string($value)) {
                    continue;
                }

                $lines = array_map(
                    fn (string $line): string => trim($line) === '-' ? '' : trim($line),
                    preg_split('/\R/u', $value) ?: [],
                );

                while ($lines !== [] && end($lines) === '') {
                    array_pop($lines);
                }

                $normalized[$key] = $lines === [] ? null : $lines;
            }
        }

        $this->merge($normalized);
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
