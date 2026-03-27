<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\MediaDemoController;
use App\Http\Controllers\TextToSpeech;

Route::get('/', function () {
    return view('welcome');
});

Route::get("/ai-media-demo", [MediaDemoController::class, 'index'])->name("ai.media.demo");
Route::post("/ai-media-demo/image", [MediaDemoController::class, 'generateImage'])->name("ai.media.image");

Route::get('/ai-tts-demo', [TextToSpeech::class, 'index'])->name('ai.media.tts.demo');
Route::post('/ai-tts-demo/tts', [TextToSpeech::class, 'generateSpeech'])->name('ai.media.tts');