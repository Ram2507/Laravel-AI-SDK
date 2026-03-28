@php
    $features = [
        [
            'key' => 'image',
            'title' => 'Image Generation',
            'eyebrow' => 'Visual Creation',
            'description' => 'Generate polished artwork and concept visuals from structured prompts, styles, and layout choices.',
            'route' => route('ai.media.demo'),
            'route_label' => 'Open Image Generation',
            'accent' => 'linear-gradient(135deg, #ff6b3d 0%, #ffb347 100%)',
        ],
        [
            'key' => 'tts',
            'title' => 'Text-to-Speech',
            'eyebrow' => 'Voice Output',
            'description' => 'Turn plain text into playable speech with language support, voice selection, and speaking instructions.',
            'route' => route('ai.media.tts.demo'),
            'route_label' => 'Open Text-to-Speech',
            'accent' => 'linear-gradient(135deg, #ff7a59 0%, #ff4d6d 100%)',
        ],
        [
            'key' => 'stt',
            'title' => 'Speech-to-Text',
            'eyebrow' => 'Transcript Workflow',
            'description' => 'Upload audio, generate transcripts, apply cleanup prompts, and export the processed result in multiple formats.',
            'route' => route('ai.media.stt.demo'),
            'route_label' => 'Open Speech-to-Text',
            'accent' => 'linear-gradient(135deg, #ff8f5a 0%, #f97316 100%)',
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel AI SDK</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&family=space-grotesk:500,700" rel="stylesheet" />
    <style>
        :root {
            --bg: #f6efe6;
            --bg-soft: #fffaf4;
            --surface: rgba(255, 250, 244, 0.78);
            --surface-strong: #fffdfa;
            --ink: #1f2933;
            --muted: #5f6c7a;
            --line: rgba(34, 39, 46, 0.12);
            --accent: #ff5b2e;
            --accent-dark: #d9481c;
            --shadow: 0 24px 60px rgba(112, 67, 32, 0.14);
            --radius-xl: 28px;
            --radius-lg: 22px;
            --container: min(1180px, calc(100% - 32px));
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            min-height: 100vh;
            color: var(--ink);
            font-family: "Instrument Sans", sans-serif;
            background:
                radial-gradient(circle at top left, rgba(255, 183, 71, 0.28), transparent 30%),
                radial-gradient(circle at top right, rgba(255, 91, 46, 0.18), transparent 24%),
                linear-gradient(180deg, #fff8f2 0%, var(--bg) 50%, #f3eadf 100%);
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .site-header {
            width: 100%;
            position: sticky;
            top: 0;
            z-index: 20;
            backdrop-filter: blur(16px);
            background: rgba(246, 239, 230, 0.88);
            border-bottom: 1px solid rgba(34, 39, 46, 0.08);
        }

        .header-inner,
        .section {
            width: var(--container);
            margin: 0 auto;
        }

        .header-inner {
            display: grid;
            grid-template-columns: 280px 1fr;
            align-items: center;
            gap: 24px;
            padding: 18px 0;
        }

        .brand {
            width: 280px;
            max-width: 100%;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand-mark {
            width: 52px;
            height: 52px;
            border-radius: 16px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, #1e232b 0%, #0f1419 100%);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08);
            color: #fff7ef;
            flex-shrink: 0;
        }

        .brand-copy {
            min-width: 0;
        }

        .brand-kicker {
            display: block;
            font-size: 12px;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 4px;
        }

        .brand-title {
            font-family: "Space Grotesk", sans-serif;
            font-size: 23px;
            font-weight: 700;
            line-height: 1.05;
        }

        .menu {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 12px;
        }

        .menu-link {
            padding: 11px 16px;
            border-radius: 999px;
            border: 1px solid transparent;
            color: var(--muted);
            font-size: 14px;
            font-weight: 600;
            transition: transform 0.18s ease, border-color 0.18s ease, background-color 0.18s ease, color 0.18s ease;
        }

        .menu-link:hover,
        .menu-link:focus-visible {
            color: var(--ink);
            border-color: rgba(255, 91, 46, 0.22);
            background: rgba(255, 255, 255, 0.72);
            transform: translateY(-1px);
            outline: none;
        }

        .feature-card {
            border-radius: var(--radius-xl);
            border: 1px solid var(--line);
            box-shadow: var(--shadow);
        }

        .card-link {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
        }

        .card-link:hover,
        .card-link:focus-visible {
            transform: translateY(-2px);
            outline: none;
        }

        .section {
            padding: 42px 0 70px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            gap: 18px;
            align-items: end;
            margin-bottom: 24px;
        }

        .section-header h2 {
            margin: 0 0 8px;
            font-family: "Space Grotesk", sans-serif;
            font-size: clamp(28px, 5vw, 38px);
            line-height: 1.05;
        }

        .section-header p {
            margin: 0;
            max-width: 60ch;
            color: var(--muted);
            line-height: 1.75;
        }

        .section-note {
            padding: 12px 14px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.72);
            border: 1px solid rgba(34, 39, 46, 0.08);
            color: var(--muted);
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
        }

        .feature-card {
            height: 100%;
            display: flex;
            flex-direction: column;
            padding: 24px;
            background:
                linear-gradient(180deg, rgba(255, 255, 255, 0.93), rgba(255, 248, 242, 0.96));
            transition: transform 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease;
        }

        .feature-card:hover {
            transform: translateY(-4px);
            border-color: rgba(255, 91, 46, 0.18);
            box-shadow: 0 28px 58px rgba(112, 67, 32, 0.16);
        }

        .card-top {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            align-items: start;
        }

        .icon-shell {
            width: 64px;
            height: 64px;
            border-radius: 20px;
            display: grid;
            place-items: center;
            color: #fff8f1;
            flex-shrink: 0;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.12);
        }

        .icon-shell svg {
            width: 28px;
            height: 28px;
        }

        .card-tag {
            display: inline-flex;
            align-items: center;
            border-radius: 999px;
            padding: 7px 11px;
            background: rgba(255, 245, 238, 0.9);
            color: var(--accent-dark);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .feature-card h3 {
            margin: 22px 0 10px;
            font-family: "Space Grotesk", sans-serif;
            font-size: 26px;
            line-height: 1.15;
        }

        .feature-card p {
            margin: 0 0 26px;
            color: var(--muted);
            line-height: 1.75;
            flex-grow: 1;
        }

        .card-link {
            justify-content: space-between;
            width: 100%;
            padding: 14px 16px;
            border-radius: 18px;
            color: var(--ink);
            background: rgba(255, 255, 255, 0.86);
            border: 1px solid rgba(34, 39, 46, 0.08);
        }

        .card-link:hover,
        .card-link:focus-visible {
            border-color: rgba(255, 91, 46, 0.2);
            box-shadow: 0 12px 24px rgba(112, 67, 32, 0.12);
        }

        .arrow {
            color: var(--accent-dark);
            font-size: 18px;
        }

        @media (max-width: 980px) {
            .header-inner {
                grid-template-columns: 1fr;
            }

            .brand {
                width: auto;
            }

            .menu {
                justify-content: flex-start;
            }

            .feature-grid {
                grid-template-columns: 1fr;
            }

            .section-header {
                flex-direction: column;
                align-items: start;
            }

            .section-note {
                white-space: normal;
            }
        }

        @media (max-width: 640px) {
            .feature-card {
                padding: 24px;
            }

            .menu {
                gap: 8px;
            }

            .menu-link {
                width: 100%;
                justify-content: center;
                display: inline-flex;
            }
        }
    </style>
</head>
<body>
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
                    <span class="brand-kicker">Platform Home</span>
                    <span class="brand-title">Laravel AI SDK</span>
                </div>
            </a>

            <nav class="menu" aria-label="Primary">
                <a class="menu-link" href="{{ route('ai.media.demo') }}">Image Generation</a>
                <a class="menu-link" href="{{ route('ai.media.tts.demo') }}">Text-to-Speech</a>
                <a class="menu-link" href="{{ route('ai.media.stt.demo') }}">Speech-to-Text</a>
            </nav>
        </div>
    </header>

    <main>
        <section class="section" id="feature-cards">
            <div class="section-header">
                <div>
                    <h2>Current AI Features</h2>
                    <p>
                        Each card below opens the corresponding demo page. The layout is intentionally modular,
                        so you can add more homepage cards later without redesigning the header or body structure.
                    </p>
                </div>
                <div class="section-note">Three live demos now. More feature cards can be added here later.</div>
            </div>

            <div class="feature-grid">
                @foreach ($features as $feature)
                    <article class="feature-card">
                        <div class="card-top">
                            <div class="icon-shell" style="background: {{ $feature['accent'] }};">
                                @switch($feature['key'])
                                    @case('image')
                                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                            <rect x="3.5" y="4.5" width="17" height="15" rx="3" stroke="currentColor" stroke-width="1.8"/>
                                            <circle cx="9" cy="10" r="1.6" fill="currentColor"/>
                                            <path d="M6.5 16.5L10.3 12.7C10.8 12.2 11.6 12.2 12.1 12.7L13.8 14.4L16.2 12C16.7 11.5 17.5 11.5 18 12L20.5 14.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        @break
                                    @case('tts')
                                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                            <path d="M5 14H8L13 18V6L8 10H5V14Z" fill="currentColor"/>
                                            <path d="M16 9.5C17.2 10.3 18 11.6 18 13C18 14.4 17.2 15.7 16 16.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                            <path d="M18.5 7C20.3 8.4 21.5 10.6 21.5 13C21.5 15.4 20.3 17.6 18.5 19" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                        </svg>
                                        @break
                                    @case('stt')
                                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                            <rect x="5.5" y="3.5" width="13" height="17" rx="3" stroke="currentColor" stroke-width="1.8"/>
                                            <path d="M8.5 9.5H15.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                            <path d="M8.5 13H15.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                            <path d="M8.5 16.5H12.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                        </svg>
                                        @break
                                @endswitch
                            </div>
                            <span class="card-tag">{{ $feature['eyebrow'] }}</span>
                        </div>

                        <h3>{{ $feature['title'] }}</h3>
                        <p>{{ $feature['description'] }}</p>

                        <a class="card-link" href="{{ $feature['route'] }}" aria-label="{{ $feature['route_label'] }}">
                            <span>View More</span>
                            <span class="arrow" aria-hidden="true">&#8594;</span>
                        </a>
                    </article>
                @endforeach
            </div>
        </section>
    </main>
</body>
</html>
