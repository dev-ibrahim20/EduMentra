<?php

namespace App\Models\Concerns;

use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

/**
 * Stores Arabic and Chinese copies of text attributes in "{attribute}_ar" and "{attribute}_zh"
 * columns, while the original attribute keeps the English text and acts as the fallback.
 */
trait HasTranslations
{
    /**
     * @var list<string>
     */
    public const TRANSLATION_LOCALES = ['ar', 'zh'];

    /**
     * The attributes that have Arabic and Chinese copies.
     *
     * @return list<string>
     */
    abstract public static function translatableAttributes(): array;

    /**
     * The translatable attributes that hold a list of strings instead of a single string.
     *
     * @return list<string>
     */
    public static function translatableListAttributes(): array
    {
        return [];
    }

    /**
     * Every "{attribute}_{locale}" column handled by the model.
     *
     * @return list<string>
     */
    public static function translationColumns(): array
    {
        $columns = [];

        foreach (static::translatableAttributes() as $attribute) {
            foreach (self::TRANSLATION_LOCALES as $locale) {
                $columns[] = "{$attribute}_{$locale}";
            }
        }

        return $columns;
    }

    public function initializeHasTranslations(): void
    {
        $this->mergeFillable(static::translationColumns());

        $listCasts = [];

        foreach (static::translatableListAttributes() as $attribute) {
            foreach (self::TRANSLATION_LOCALES as $locale) {
                $listCasts["{$attribute}_{$locale}"] = 'array';
            }
        }

        $this->mergeCasts($listCasts);
    }

    /**
     * The attribute in English, Arabic and Chinese. A missing translation falls back to English.
     *
     * @return array{en: string, ar: string, zh: string}
     */
    public function translations(string $attribute): array
    {
        $english = (string) $this->getAttribute($attribute);

        return [
            'en' => $english,
            'ar' => filled($this->getAttribute("{$attribute}_ar")) ? (string) $this->getAttribute("{$attribute}_ar") : $english,
            'zh' => filled($this->getAttribute("{$attribute}_zh")) ? (string) $this->getAttribute("{$attribute}_zh") : $english,
        ];
    }

    /**
     * Each item of a list attribute in English, Arabic and Chinese, matched by position.
     *
     * @return list<array{en: string, ar: string, zh: string}>
     */
    public function translatedListItems(string $attribute): array
    {
        $arabic = array_values($this->getAttribute("{$attribute}_ar") ?? []);
        $chinese = array_values($this->getAttribute("{$attribute}_zh") ?? []);
        $items = [];

        foreach (array_values($this->getAttribute($attribute) ?? []) as $index => $english) {
            $items[] = [
                'en' => (string) $english,
                'ar' => filled($arabic[$index] ?? null) ? (string) $arabic[$index] : (string) $english,
                'zh' => filled($chinese[$index] ?? null) ? (string) $chinese[$index] : (string) $english,
            ];
        }

        return $items;
    }

    /**
     * The data-en / data-ar / data-zh attributes read by the website language switcher.
     * When a limit is given, every language is shortened the same way as Str::limit().
     */
    public function translationAttributes(string $attribute, ?int $limit = null): HtmlString
    {
        $translations = $this->translations($attribute);

        if ($limit !== null) {
            $translations = array_map(fn (string $text): string => Str::limit($text, $limit), $translations);
        }

        return static::translationDataAttributes($translations);
    }

    /**
     * The language switcher attributes for a list attribute shown as one joined string.
     */
    public function translatedListAttributes(string $attribute, string $separator = ', '): HtmlString
    {
        $items = collect($this->translatedListItems($attribute));

        return static::translationDataAttributes([
            'en' => $items->pluck('en')->implode($separator),
            'ar' => $items->pluck('ar')->implode($separator === ', ' ? '، ' : $separator),
            'zh' => $items->pluck('zh')->implode($separator === ', ' ? '、' : $separator),
        ]);
    }

    /**
     * Values are escaped twice because the language switcher writes them with innerHTML,
     * so stored text is always displayed as plain text and never rendered as markup.
     *
     * @param  array{en: string, ar: string, zh: string}  $values
     */
    public static function translationDataAttributes(array $values): HtmlString
    {
        return new HtmlString(collect(['en', 'ar', 'zh'])
            ->map(fn (string $locale): string => sprintf('data-%s="%s"', $locale, e(e($values[$locale] ?? ''))))
            ->implode(' '));
    }
}
