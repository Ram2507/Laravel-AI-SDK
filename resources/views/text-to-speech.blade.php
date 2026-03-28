<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel AI SDK - Media Demo</title>

    <style>
        /* Basic page styling */
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f5f7fb;
            margin: 0;
            padding: 0;
            color: #1f2937;
        }

@include('partials.site-header-styles')

        /* Main wrapper */
        .container {
            width: min(1200px, 92%);
            margin: 30px auto;
        }

        /* Page heading */
        .page-title {
            margin-bottom: 8px;
            font-size: 32px;
            font-weight: 700;
        }

        .page-subtitle {
            margin-top: 0;
            color: #6b7280;
            margin-bottom: 24px;
        }

        /* Grid for 3 cards */
        .grid {
            display: grid;
            grid-template-columns: repeat(1, 1fr);
            gap: 20px;
        }

        /* Responsive layout */
        @media (max-width: 1000px) {
            .grid {
                grid-template-columns: 1fr;
            }
        }

        /* Card styling */
        .card {
            background: #ffffff;
            border-radius: 14px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.06);
            padding: 20px;
        }

        .card h2 {
            margin-top: 0;
            font-size: 22px;
        }

        .muted {
            color: #6b7280;
            font-size: 14px;
        }

        /* Form elements */
        label {
            display: block;
            margin-top: 14px;
            margin-bottom: 6px;
            font-weight: 600;
        }

        input[type="text"],
        input[type="file"],
        select,
        textarea {
            width: 100%;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            padding: 10px 12px;
            font-size: 14px;
            box-sizing: border-box;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        .checkbox-wrap {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 14px;
        }

        .checkbox-wrap input {
            width: auto;
        }

        .btn {
            margin-top: 18px;
            background: #ef4444;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 12px 16px;
            cursor: pointer;
            font-weight: 700;
            display: inline-block;
            text-decoration: none;
        }

        .btn:hover {
            opacity: 0.92;
        }

        .result {
            margin-top: 20px;
            padding: 14px;
            border-radius: 12px;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
        }

        .result img {
            width: 100%;
            border-radius: 12px;
            margin-top: 10px;
        }

        audio {
            width: 100%;
            margin-top: 12px;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
        }

        .alert-danger {
            background: #fee2e2;
            color: #991b1b;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .small {
            font-size: 13px;
            color: #6b7280;
        }

        .output-box {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 12px;
            white-space: pre-wrap;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    @include('partials.site-header')

    <div class="container">
        {{-- Page title --}}
        <h1 class="page-title">Laravel AI SDK - Media Features: Text to Speech</h1>
        <p class="page-subtitle">
            Live UI examples for Image Generation, Text-to-Speech, and Speech-to-Text.
        </p>

        {{-- Global error message from controller --}}
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        {{-- Validation errors --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Please fix these errors:</strong>
                <ul style="margin-bottom:0;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid">
           
            <div class="card">
                <h2>2) Audio / TTS</h2>
                <p class="muted">
                    Enter text, choose voice behavior, and generate playable audio.
                </p>

                <form action="{{ route('ai.media.tts')}}" method="POST">
                    @csrf

                    {{-- Text that should be converted into speech --}}
                    <label for="text">Text to Convert</label>
                    <textarea name="text" id="text" placeholder="Example: Welcome to my Laravel AI SDK tutorial...">{{ old('text') }}</textarea>

                    {{-- Simple voice mode selector --}}
                    <label for="voice_type">Voice Type</label>
                    <select name="voice_type" id="voice_type">
                        <option value="female" {{ old('voice_type') === 'female' ? 'selected' : '' }}>Female</option>
                        <option value="male" {{ old('voice_type') === 'male' ? 'selected' : '' }}>Male</option>
                        <option value="custom" {{ old('voice_type') === 'custom' ? 'selected' : '' }}>Custom Voice Name / ID</option>
                    </select>

                  

                    {{-- Only useful when custom voice is selected --}}
                    <label for="custom_voice">Custom Voice Name / ID (optional)</label>
                    <input type="text" name="custom_voice" id="custom_voice" value="{{ old('custom_voice') }}" placeholder="Example: voice-id-or-name">

                    <label for="language">Language</label>
                    <select name="language" id="language">
                        <option value="en" {{ old('language') === 'en' ? 'selected' : '' }}>English</option>
                        <option value="hi" {{ old('language') === 'hi' ? 'selected' : '' }}>Hindi</option>
                        <option value="te" {{ old('language') === 'te' ? 'selected' : '' }}>Telugu</option>
                    </select>

                    {{-- Prompt-like instruction that controls speaking style --}}
                    <label for="speaking_instructions">Speaking Instructions (optional)</label>
                    <textarea name="speaking_instructions" id="speaking_instructions" placeholder="Example: Speak like a calm teacher with clear pronunciation">{{ old('speaking_instructions') }}</textarea>

                    <button class="btn" type="submit">Generate Speech</button>
                </form>

                {{-- Show result after successful speech generation --}}
                @if (session('tts_result'))
                    <div class="result">
                        <strong>Source Text:</strong>
                        <div class="output-box">{{ session('tts_result.text') }}</div>

                        <p class="small">Voice Type: {{ session('tts_result.voice_type') }}</p>
                        <p class="small">Language: {{ session('tts_result.language') }}</p>

                        @if (session('tts_result.generated_text') && session('tts_result.generated_text') !== session('tts_result.text'))
                            <strong>Speech Text Used:</strong>
                            <div class="output-box">{{ session('tts_result.generated_text') }}</div>
                        @endif

                        @if (session('tts_result.speaking_instructions'))
                            <strong>Speaking Instructions:</strong>
                            <div class="output-box">{{ session('tts_result.speaking_instructions') }}</div>
                        @endif

                        {{-- HTML audio player --}}
                        <audio controls>
                            <source src="{{ session('tts_result.url') }}" type="audio/mpeg">
                            Your browser does not support the audio element.
                        </audio>

                        <a
                            class="btn"
                            href="{{ session('tts_result.url') }}"
                            download="{{ basename(session('tts_result.path')) }}"
                        >
                            Download Audio File
                        </a>

                        <p class="small">Saved Path: {{ session('tts_result.path') }}</p>
                    </div>
                @endif
            </div>

          
        </div>
    </div>
</body>
</html>
