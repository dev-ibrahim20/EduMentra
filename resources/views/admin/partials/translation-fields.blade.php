{{--
    Arabic and Chinese copies of a model's translatable fields, laid out like the main (English) form.

    "list" fields get the same add/remove rows as the English list. Rows are matched to the English
    items by position, so adding or removing an English item does the same in both translations.

    @param  \Illuminate\Database\Eloquent\Model  $model
    @param  list<array{name: string, label: string, type?: 'text'|'textarea'|'list', max?: int, rows?: int, itemLabel?: string, addLabel?: string}>  $fields
    @param  string|null  $gridClass
    @param  string|null  $fieldClass
    @param  string|null  $wideClass
    @param  string|null  $errorClass
    @param  int|null  $firstSectionNumber  Numbers the two sections when the form's own sections are numbered.
--}}
@php
    $gridClass ??= 'program-form-grid';
    $fieldClass ??= 'program-field';
    $wideClass ??= 'program-field-full';
    $errorClass ??= 'program-field-error';
    $firstSectionNumber ??= null;
    $translationLocales = [
        'ar' => ['label' => 'البيانات باللغة العربية', 'suffix' => 'بالعربية', 'dir' => 'rtl', 'lang' => 'ar', 'badge' => 'ع'],
        'zh' => ['label' => 'البيانات باللغة الصينية', 'suffix' => 'بالصينية', 'dir' => 'ltr', 'lang' => 'zh-CN', 'badge' => '中'],
    ];
@endphp

@foreach ($translationLocales as $locale => $localeMeta)
    <div class="review-form-section-heading">
        <span class="review-section-number" aria-hidden="true">{{ $firstSectionNumber === null ? $localeMeta['badge'] : sprintf('%02d', $firstSectionNumber + $loop->index) }}</span>
        <span><strong>{{ $localeMeta['label'] }}</strong><small>اختياري. أي حقل تتركه فارغًا سيظهر مكانه النص الإنجليزي في الموقع.</small></span>
    </div>

    <div class="{{ $gridClass }}">
        @foreach ($fields as $field)
            @php
                $inputName = $field['name'].'_'.$locale;
                $inputId = 'translation_'.$inputName;
                $type = $field['type'] ?? 'text';
                $value = old($inputName, $model->{$inputName});
            @endphp
            <div class="{{ $fieldClass }} {{ $type === 'text' ? '' : $wideClass }}">
                @if ($type === 'list')
                    @php
                        $englishItems = old($field['name'], $model->{$field['name']});
                        $rowCount = max(1, is_array($englishItems) ? count($englishItems) : 0);
                        $translatedItems = array_pad(is_array($value) ? array_values($value) : [], $rowCount, '');
                    @endphp
                    <div class="program-feature-heading">
                        <div><label>{{ $field['label'] }} ({{ $localeMeta['suffix'] }})</label><small>بنفس ترتيب العناصر الإنجليزية.</small></div>
                        <button class="program-button program-button-secondary" type="button" data-translation-list-add="{{ $inputName }}">{{ $field['addLabel'] }}</button>
                    </div>
                    <div class="program-feature-list" data-translation-list="{{ $inputName }}" data-english-field="{{ $field['name'] }}">
                        @foreach ($translatedItems as $item)
                            <div class="program-feature-row">
                                <input type="text" name="{{ $inputName }}[]" value="{{ $item }}" maxlength="{{ $field['max'] }}" dir="{{ $localeMeta['dir'] }}" lang="{{ $localeMeta['lang'] }}" aria-label="{{ $field['itemLabel'] }} ({{ $localeMeta['suffix'] }})">
                                <button class="program-feature-remove" type="button" aria-label="حذف {{ $field['itemLabel'] }} ({{ $localeMeta['suffix'] }})">حذف</button>
                            </div>
                        @endforeach
                    </div>
                @else
                    <label for="{{ $inputId }}">{{ $field['label'] }} ({{ $localeMeta['suffix'] }})</label>
                    @if ($type === 'textarea')
                        <textarea id="{{ $inputId }}" name="{{ $inputName }}" rows="{{ $field['rows'] ?? 5 }}" maxlength="{{ $field['max'] }}" dir="{{ $localeMeta['dir'] }}" lang="{{ $localeMeta['lang'] }}">{{ $value }}</textarea>
                    @else
                        <input id="{{ $inputId }}" name="{{ $inputName }}" type="text" value="{{ $value }}" maxlength="{{ $field['max'] }}" dir="{{ $localeMeta['dir'] }}" lang="{{ $localeMeta['lang'] }}">
                    @endif
                @endif

                @error($inputName)<span class="{{ $errorClass }}">{{ $message }}</span>@enderror
                @foreach ($errors->get($inputName.'.*') as $itemErrors)
                    @foreach ($itemErrors as $error)<span class="{{ $errorClass }}">{{ $error }}</span>@endforeach
                @endforeach
            </div>
        @endforeach
    </div>
@endforeach

@once
    <script>
        document.querySelectorAll('[data-translation-list]').forEach((list) => {
            const englishList = document.querySelector(`input[name="${list.dataset.englishField}[]"]`)
                ?.closest('.program-feature-row')?.parentElement;

            const addRow = () => {
                const row = list.firstElementChild.cloneNode(true);
                row.querySelector('input').value = '';
                list.append(row);

                return row;
            };

            const removeRow = (row) => {
                if (row && list.children.length > 1) {
                    row.remove();
                } else if (row) {
                    row.querySelector('input').value = '';
                }
            };

            const showEnglishItems = () => {
                [...list.children].forEach((row, index) => {
                    const english = englishList?.children[index]?.querySelector('input').value.trim();
                    row.querySelector('input').placeholder = english ? `ترجمة: ${english}` : '';
                });
            };

            document.querySelector(`[data-translation-list-add="${list.dataset.translationList}"]`)
                .addEventListener('click', () => {
                    addRow().querySelector('input').focus();
                    showEnglishItems();
                });

            list.addEventListener('click', (event) => {
                if (event.target.closest('.program-feature-remove')) {
                    removeRow(event.target.closest('.program-feature-row'));
                    showEnglishItems();
                }
            });

            if (englishList) {
                englishList.addEventListener('input', showEnglishItems);

                new MutationObserver((records) => {
                    records.forEach((record) => {
                        if (![...record.removedNodes].some((node) => node.nodeType === Node.ELEMENT_NODE)) {
                            return;
                        }

                        let index = 0;

                        for (let node = record.previousSibling; node; node = node.previousSibling) {
                            index += node.nodeType === Node.ELEMENT_NODE ? 1 : 0;
                        }

                        removeRow(list.children[index]);
                    });

                    while (list.children.length < englishList.children.length) {
                        addRow();
                    }

                    showEnglishItems();
                }).observe(englishList, { childList: true });
            }

            showEnglishItems();
        });
    </script>
@endonce
