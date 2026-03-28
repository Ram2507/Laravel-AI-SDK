<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel AI SDK - Speech to Text</title>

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
        <h1 class="page-title">Laravel AI SDK - Media Features Demo: Speech to Text</h1>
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
           

            {{-- ========================================================= --}}
            {{-- 3) SPEECH TO TEXT CARD                                   --}}
            {{-- ========================================================= --}}
            <div class="card">
                <h2>3) Transcription / STT</h2>
                <p class="muted">
                    Upload audio, get transcript, and optionally transform it with your own prompt.
                </p>

                <form action="{{route('ai.media.stt')}}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- Audio upload --}}
                    <label for="audio">Upload Audio File</label>
                    <input type="file" name="audio" id="audio" accept="audio/*,.mp3,.wav,.m4a,.webm,.ogg,.mpeg,.mpga" required>
                    <p class="small">Audio only. Supported examples: MP3, WAV, M4A, WEBM, OGG, MPEG, MPGA. Video files such as MP4 or MOV are not supported by this form.</p>

                    {{-- Diarization checkbox --}}
                    <div class="checkbox-wrap">
                        <input type="checkbox" name="diarize" id="diarize" value="1" {{ old('diarize') ? 'checked' : '' }}>
                        <label for="diarize" style="margin:0;">Enable diarization</label>
                    </div>

                    {{-- Prompt to transform transcript after raw STT --}}
                    <label for="cleanup_prompt">Post-Processing Prompt (optional)</label>
                    <textarea name="cleanup_prompt" id="cleanup_prompt" placeholder="Example: Convert this transcript into clean meeting notes with bullet points">{{ old('cleanup_prompt') }}</textarea>

                    <button class="btn" type="submit">Transcribe Audio</button>
                </form>

                {{-- Show transcript result --}}
                @if (session('stt_result'))
                    <div class="result">
                        <p class="small">Uploaded File: {{ session('stt_result.file_name') }}</p>
                        <p class="small">Diarization Enabled: {{ session('stt_result.diarize_enabled') ? 'Yes' : 'No' }}</p>

                        <strong>Raw Transcript:</strong>
                        <div class="output-box">{{ session('stt_result.raw_transcript') }}</div>

                        @if (session('stt_result.cleanup_prompt'))
                            <strong style="display:block; margin-top:12px;">Post-Processing Prompt:</strong>
                            <div class="output-box">{{ session('stt_result.cleanup_prompt') }}</div>

                            <strong style="display:block; margin-top:12px;">Final Output:</strong>
                            <div class="output-box">{{ session('stt_result.final_output') }}</div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
