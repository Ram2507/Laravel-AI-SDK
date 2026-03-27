<?php

use Illuminate\Support\Facades\Storage;
use Laravel\Ai\AnonymousAgent;
use Laravel\Ai\Audio;

test('selected non english language is translated before speech generation', function () {
    Storage::fake('public');
    Audio::fake();
    AnonymousAgent::fake([
        'నమస్కారం ప్రపంచం',
    ])->preventStrayPrompts();

    $storedPath = null;

    $response = $this->from('/ai-tts-demo')->post(route('ai.media.tts'), [
        'text' => 'Hello world',
        'voice_type' => 'female',
        'custom_voice' => '',
        'language' => 'te',
        'speaking_instructions' => 'Speak warmly.',
    ]);

    $response->assertRedirect('/ai-tts-demo');
    $response->assertSessionMissing('error');
    $response->assertSessionHas('tts_result', function (array $ttsResult) use (&$storedPath) {
        $storedPath = $ttsResult['path'];

        return $ttsResult['text'] === 'Hello world'
            && $ttsResult['generated_text'] === 'నమస్కారం ప్రపంచం'
            && $ttsResult['language'] === 'Telugu'
            && str_starts_with($ttsResult['path'], 'ai-audio/')
            && str_ends_with($ttsResult['path'], '.mp3');
    });

    expect($storedPath)->not->toBeNull();

    Storage::disk('public')->assertExists($storedPath);

    AnonymousAgent::assertPrompted(function ($prompt) {
        return $prompt->prompt === 'Hello world'
            && str_contains($prompt->agent->instructions(), 'Translate the user text into Telugu.');
    });

    Audio::assertGenerated(function ($prompt) {
        return $prompt->contains('నమస్కారం ప్రపంచం')
            && $prompt->isFemale()
            && str_contains($prompt->instructions ?? '', 'Speak naturally and clearly in Telugu.')
            && str_contains($prompt->instructions ?? '', 'Speak warmly.');
    });
});

test('english speech generation skips translation', function () {
    Storage::fake('public');
    Audio::fake();
    AnonymousAgent::fake()->preventStrayPrompts();

    $response = $this->from('/ai-tts-demo')->post(route('ai.media.tts'), [
        'text' => 'Hello world',
        'voice_type' => 'male',
        'custom_voice' => '',
        'language' => 'en',
        'speaking_instructions' => '',
    ]);

    $response->assertRedirect('/ai-tts-demo');
    $response->assertSessionMissing('error');
    $response->assertSessionHas('tts_result', function (array $ttsResult) {
        return $ttsResult['text'] === 'Hello world'
            && $ttsResult['generated_text'] === 'Hello world'
            && $ttsResult['language'] === 'English';
    });

    AnonymousAgent::assertNeverPrompted();

    Audio::assertGenerated(function ($prompt) {
        return $prompt->contains('Hello world')
            && $prompt->isMale()
            && str_contains($prompt->instructions ?? '', 'Speak naturally and clearly in English.');
    });
});
