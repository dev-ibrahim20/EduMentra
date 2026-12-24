{{--
    One title with its description, in English (required, shown when a translation is empty) and in Arabic and Chinese.

    @param  int|string  $itemIndex  The row's index, or "__INDEX__" in the template for new rows.
    @param  array<string, string|null>  $item
--}}
@php
    $itemLanguages = [
        '' => ['label' => 'بالإنجليزية', 'dir' => 'ltr', 'lang' => 'en', 'required' => true],
        '_ar' => ['label' => 'بالعربية', 'dir' => 'rtl', 'lang' => 'ar', 'required' => false],
        '_zh' => ['label' => 'بالصينية', 'dir' => 'ltr', 'lang' => 'zh-CN', 'required' => false],
    ];
@endphp
<div class="learning-action-item-row">
    @foreach ($itemLanguages as $suffix => $language)
        <div class="learning-action-item-language">
            <div class="program-field">
                <label for="items_{{ $itemIndex }}_title{{ $suffix }}">العنوان ({{ $language['label'] }}) @if ($language['required'])<span aria-hidden="true">*</span>@endif</label>
                <input id="items_{{ $itemIndex }}_title{{ $suffix }}" type="text" name="items[{{ $itemIndex }}][title{{ $suffix }}]" value="{{ $item['title'.$suffix] ?? '' }}" maxlength="150" dir="{{ $language['dir'] }}" lang="{{ $language['lang'] }}" @required($language['required'])>
            </div>
            <div class="program-field">
                <label for="items_{{ $itemIndex }}_description{{ $suffix }}">الوصف ({{ $language['label'] }}) @if ($language['required'])<span aria-hidden="true">*</span>@endif</label>
                <textarea id="items_{{ $itemIndex }}_description{{ $suffix }}" name="items[{{ $itemIndex }}][description{{ $suffix }}]" rows="3" maxlength="10000" dir="{{ $language['dir'] }}" lang="{{ $language['lang'] }}" @required($language['required'])>{{ $item['description'.$suffix] ?? '' }}</textarea>
            </div>
        </div>
    @endforeach
    <button class="program-feature-remove" type="button" aria-label="حذف العنوان ووصفه">حذف</button>
</div>
