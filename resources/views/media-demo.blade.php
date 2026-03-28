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

        .image-result-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 12px;
        }

        .download-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 999px;
            border: 1px solid #d1d5db;
            background: #ffffff;
            color: #1f2937;
            text-decoration: none;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .download-link:hover {
            background: #f3f4f6;
            transform: translateY(-1px);
        }

        .download-link svg {
            width: 18px;
            height: 18px;
        }
    </style>
</head>
<body>
    @include('partials.site-header')

    <div class="container">
        {{-- Page title --}}
        <h1 class="page-title">Laravel AI SDK - Media Features Demo</h1>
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
            {{-- 1) IMAGE GENERATION CARD                                 --}}
            {{-- ========================================================= --}}
            <div class="card">
                <h2>1) Image Generation</h2>
                <p class="muted">
                    Type a prompt, optionally add style instructions, and optionally upload a reference image.
                </p>

                <form action="{{route('ai.media.image')}}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- Main image prompt --}}
                    <label for="prompt">Image Prompt</label>
                    <textarea name="prompt" id="prompt" placeholder="Example: A futuristic Laravel developer working on a glowing dashboard">{{ old('prompt') }}</textarea>

                    {{-- Optional style instructions --}}
                    <label for="style">Style Instructions (optional)</label>
                    <textarea name="style" id="style" placeholder="Example: cinematic lighting, ultra detailed, realistic">{{ old('style') }}</textarea>

                    {{-- Aspect ratio selector --}}
                    <label for="size">Aspect Ratio</label>
                    <select name="size" id="size">
                        <option value="square" {{ old('size') === 'square' ? 'selected' : '' }}>Square</option>
                        <option value="portrait" {{ old('size') === 'portrait' ? 'selected' : '' }}>Portrait</option>
                        <option value="landscape" {{ old('size') === 'landscape' ? 'selected' : '' }}>Landscape</option>
                    </select>

                    {{-- Optional reference image for image-to-image style generation --}}
                    <label for="reference_image">Reference Image (optional)</label>
                    <input type="file" name="reference_image" id="reference_image" accept=".jpg,.jpeg,.png,.gif,.webp,image/jpeg,image/png,image/gif,image/webp">
                    <p class="small">Accepted formats: JPG, JPEG, PNG, GIF, WEBP. Maximum size: 10 MB.</p>

                    <button class="btn" type="submit">Generate Image</button>
                </form>

                {{-- Show result after successful image generation --}}
                @if (session('image_result'))
                    <div class="result">
                        <strong>Final Prompt Used:</strong>
                        <div class="output-box">{{ session('image_result.prompt') }}</div>

                        <div class="image-result-header">
                            <strong>Generated Image:</strong>
                            <a
                                class="download-link"
                                href="{{ session('image_result.url') }}"
                                download="{{ basename(session('image_result.path')) }}"
                                aria-label="Download generated image"
                                title="Download image"
                            >
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 3v12"></path>
                                    <path d="m7 10 5 5 5-5"></path>
                                    <path d="M5 21h14"></path>
                                </svg>
                            </a>
                        </div>
                        <img src="{{ session('image_result.url') }}" alt="Generated AI Image">

                        <p class="small">Saved Path: {{ session('image_result.path') }}</p>
                    </div>
                @endif
            </div>  
        </div>
    </div>
</body>
</html>
