{{--
    Professional "nothing here yet" card used when a list has no items.

    @param  string  $icon  Font Awesome classes for the main icon, e.g. "fas fa-book-open".
    @param  array{en: string, ar: string, zh: string}  $title
    @param  array{en: string, ar: string, zh: string}  $text
    @param  array{en: string, ar: string, zh: string}|null  $eyebrow
    @param  list<array{url: string, icon: string, label: array{en: string, ar: string, zh: string}, variant?: 'primary'|'secondary'}>  $actions
--}}
@php
    $eyebrow ??= ['en' => 'COMING SOON', 'ar' => 'قريبًا', 'zh' => '即将推出'];
    $actions ??= [];
@endphp
<div class="empty-state-wrap">
    <div class="empty-state" role="status">
        <span class="empty-state-ring empty-state-ring-one" aria-hidden="true"></span>
        <span class="empty-state-ring empty-state-ring-two" aria-hidden="true"></span>

        <div class="empty-state-icon" aria-hidden="true">
            <i class="{{ $icon }}"></i>
            <span class="empty-state-icon-badge"><i class="fas fa-hourglass-half"></i></span>
        </div>

        <span class="empty-state-eyebrow" data-en="{{ $eyebrow['en'] }}" data-ar="{{ $eyebrow['ar'] }}" data-zh="{{ $eyebrow['zh'] }}">{{ $eyebrow['en'] }}</span>

        <h3 class="empty-state-title" data-en="{{ $title['en'] }}" data-ar="{{ $title['ar'] }}" data-zh="{{ $title['zh'] }}">{{ $title['en'] }}</h3>

        <p class="empty-state-text" data-en="{{ $text['en'] }}" data-ar="{{ $text['ar'] }}" data-zh="{{ $text['zh'] }}">{{ $text['en'] }}</p>

        @if ($actions !== [])
            <div class="empty-state-actions">
                @foreach ($actions as $action)
                    <a href="{{ $action['url'] }}" class="empty-state-btn empty-state-btn-{{ $action['variant'] ?? 'primary' }}">
                        <i class="{{ $action['icon'] }}" aria-hidden="true"></i>
                        <span data-en="{{ $action['label']['en'] }}" data-ar="{{ $action['label']['ar'] }}" data-zh="{{ $action['label']['zh'] }}">{{ $action['label']['en'] }}</span>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</div>

@once
    <style>
        .empty-state-wrap {
            grid-column: 1 / -1;
            width: 100%;
            padding: 8px 0;
        }

        .empty-state {
            position: relative;
            overflow: hidden;
            max-width: 760px;
            margin: 0 auto;
            padding: 56px 32px 48px;
            text-align: center;
            background: linear-gradient(160deg, #ffffff 0%, #fbf8f0 100%);
            border: 1px solid rgba(201, 162, 83, 0.35);
            border-radius: 28px;
            box-shadow: 0 24px 60px rgba(6, 55, 47, 0.08);
        }

        .empty-state-ring {
            position: absolute;
            border-radius: 50%;
            border: 1px solid rgba(201, 162, 83, 0.25);
            pointer-events: none;
        }

        .empty-state-ring-one {
            width: 260px;
            height: 260px;
            top: -120px;
            inset-inline-end: -90px;
        }

        .empty-state-ring-two {
            width: 180px;
            height: 180px;
            bottom: -90px;
            inset-inline-start: -60px;
            background: rgba(6, 55, 47, 0.03);
        }

        .empty-state-icon {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 96px;
            height: 96px;
            margin: 0 auto 22px;
            border-radius: 50%;
            color: var(--gold, #c9a253);
            font-size: 36px;
            background: var(--primary, #06372F);
            box-shadow: 0 0 0 10px rgba(6, 55, 47, 0.06), 0 16px 30px rgba(6, 55, 47, 0.25);
        }

        .empty-state-icon-badge {
            position: absolute;
            bottom: 0;
            inset-inline-end: -4px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            font-size: 14px;
            color: var(--primary, #06372F);
            background: var(--gold-light, #EBC675);
            border: 3px solid #ffffff;
        }

        .empty-state-eyebrow {
            display: inline-block;
            margin-bottom: 12px;
            padding: 6px 16px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.12em;
            color: var(--gold, #c9a253);
            background: rgba(201, 162, 83, 0.12);
        }

        .empty-state-title {
            margin-bottom: 12px;
            font-size: clamp(22px, 3vw, 30px);
            font-weight: 800;
            color: var(--primary, #06372F);
        }

        .empty-state-text {
            max-width: 520px;
            margin: 0 auto 28px;
            font-size: 16px;
            line-height: 1.8;
            color: var(--text, #18352F);
            opacity: 0.75;
        }

        .empty-state-actions {
            position: relative;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 12px;
        }

        .empty-state-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 13px 26px;
            border-radius: 999px;
            font-size: 15px;
            font-weight: 700;
            text-decoration: none;
            transition: var(--transition, all .35s ease);
        }

        .empty-state-btn-primary {
            color: #ffffff;
            background: var(--primary, #06372F);
            box-shadow: 0 10px 24px rgba(6, 55, 47, 0.22);
        }

        .empty-state-btn-primary:hover {
            color: var(--primary, #06372F);
            background: var(--gold, #c9a253);
            transform: translateY(-2px);
        }

        .empty-state-btn-secondary {
            color: var(--primary, #06372F);
            background: transparent;
            border: 1.5px solid rgba(6, 55, 47, 0.25);
        }

        .empty-state-btn-secondary:hover {
            color: var(--primary, #06372F);
            border-color: var(--gold, #c9a253);
            background: rgba(201, 162, 83, 0.1);
            transform: translateY(-2px);
        }

        @media (max-width: 575.98px) {
            .empty-state {
                padding: 44px 20px 36px;
                border-radius: 22px;
            }

            .empty-state-btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
@endonce
