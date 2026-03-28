@php
    $navigationItems = [
        [
            'label' => 'Image Generation',
            'url' => route('ai.media.demo'),
            'active' => request()->routeIs('ai.media.demo') || request()->routeIs('ai.media.image'),
        ],
        [
            'label' => 'Text-to-Speech',
            'url' => route('ai.media.tts.demo'),
            'active' => request()->routeIs('ai.media.tts.demo') || request()->routeIs('ai.media.tts'),
        ],
        [
            'label' => 'Speech-to-Text',
            'url' => route('ai.media.stt.demo'),
            'active' => request()->routeIs('ai.media.stt.demo') || request()->routeIs('ai.media.stt'),
        ],
    ];
@endphp
<header class="site-header">
    <div class="header-inner">
        <a class="brand" href="{{ url('/') }}">
            <div class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M7 5.5H17L12 18.5H7L12 5.5Z" fill="currentColor"/>
                    <path d="M5 5.5H9.75L14.75 18.5H10L5 5.5Z" fill="currentColor" opacity="0.72"/>
                </svg>
            </div>
            <div class="brand-copy">
                <span class="brand-kicker">AI Workspace</span>
                <span class="brand-title">Laravel AI SDK</span>
            </div>
        </a>

        <nav class="menu" aria-label="Primary">
            @foreach ($navigationItems as $item)
                <a
                    class="menu-link{{ $item['active'] ? ' is-active' : '' }}"
                    href="{{ $item['url'] }}"
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>
    </div>
</header>
