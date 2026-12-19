{{--
    Arabic and Chinese copies of a model's translatable fields.

    @param  \Illuminate\Database\Eloquent\Model  $model
    @param  list<array{name: string, label: string, type?: 'text'|'textarea'|'list', max?: int}>  $fields
    @param  string|null  $gridClass
    @param  string|null  $fieldClass
    @param  string|null  $wideClass
    @param  string|null  $errorClass
    @param  string|null  $headingClass
--}}
@php
    $gridClass ??= 'program-form-grid';
    $fieldClass ??= 'program-field';
    $wideClass ??= 'program-field-full';
    $errorClass ??= 'program-field-error';
    $headingClass ??= 'program-translation-heading';
    $translationLocales = [
        'ar' => ['label' => 'الترجمة العربية', 'suffix' => 'بالعربية', 'dir' => 'rtl', 'lang' => 'ar'],
        'zh' => ['label' => 'الترجمة الصينية', 'suffix' => 'بالصينية', 'dir' => 'ltr', 'lang' => 'zh-CN'],
    ];
@endphp

@foreach ($translationLocales as $locale => $localeMeta)
    <details class="translation-fields" @if ($errors->hasAny(collect($fields)->map(fn ($field) => $field['name'].'_'.$locale)->all())) open @endif>
        <summary class="{{ $headingClass }}">
            <strong>{{ $localeMeta['label'] }}</strong>
            <small>اختياري. لو تركت أي حقل فارغًا سيظهر النص الإنجليزي في الموقع.</small>
        </summary>

        <div class="{{ $gridClass }}">
            @foreach ($fields as $field)
                @php
                    $inputName = $field['name'].'_'.$locale;
                    $inputId = 'translation_'.$inputName;
                    $type = $field['type'] ?? 'text';
                    $value = old($inputName, $model->{$inputName});

                    if (is_array($value)) {
                        $value = implode("\n", array_map(fn ($item) => filled($item) ? $item : '-', $value));
                    }
                @endphp
                <div class="{{ $fieldClass }} {{ $type === 'text' ? '' : $wideClass }}">
                    <label for="{{ $inputId }}">{{ $field['label'] }} ({{ $localeMeta['suffix'] }})</label>

                    @if ($type === 'text')
                        <input id="{{ $inputId }}" name="{{ $inputName }}" type="text" value="{{ $value }}" dir="{{ $localeMeta['dir'] }}" lang="{{ $localeMeta['lang'] }}" @if (isset($field['max'])) maxlength="{{ $field['max'] }}" @endif>
                    @else
                        <textarea id="{{ $inputId }}" name="{{ $inputName }}" rows="{{ $type === 'list' ? 4 : 5 }}" dir="{{ $localeMeta['dir'] }}" lang="{{ $localeMeta['lang'] }}" @if (isset($field['max']) && $type === 'textarea') maxlength="{{ $field['max'] }}" @endif>{{ $value }}</textarea>
                        @if ($type === 'list')
                            <small>اكتب كل عنصر في سطر منفصل وبنفس ترتيب العناصر الإنجليزية. اكتب - مكان أي عنصر لا تريد ترجمته.</small>
                        @endif
                    @endif

                    @error($inputName)<span class="{{ $errorClass }}">{{ $message }}</span>@enderror
                    @foreach ($errors->get($inputName.'.*') as $itemErrors)
                        @foreach ($itemErrors as $error)<span class="{{ $errorClass }}">{{ $error }}</span>@endforeach
                    @endforeach
                </div>
            @endforeach
        </div>
    </details>
@endforeach

@once
    <style>
        .translation-fields {
            margin-top: 1.5rem;
            border: 1px solid rgba(6, 55, 47, 0.15);
            border-radius: 14px;
            padding: 0.75rem 1.25rem;
        }

        .translation-fields > summary {
            cursor: pointer;
            display: flex;
            flex-wrap: wrap;
            align-items: baseline;
            gap: 0.25rem 0.75rem;
            padding: 0.5rem 0;
        }

        .translation-fields > summary small {
            opacity: 0.7;
        }

        .translation-fields[open] > summary {
            margin-bottom: 1rem;
        }
    </style>
@endonce
