<?php

namespace App\Http\Controllers;
use Laravel\Ai\Audio;
use function Laravel\Ai\agent;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class TextToSpeech extends Controller
{
   public function index()
   {
        return view("text-to-speech");
   }
   public function generateSpeech(Request $request)
   {
        $validated = $request->validate([
            'text' => ['required', 'string', 'max:5000'],
            'voice_type' => ['required', 'in:female,male,custom'],
            'custom_voice' => ['nullable', 'string', 'max:255'],
            'language' => ['required', 'in:en,hi,te'],
            'speaking_instructions' => ['nullable', 'string', 'max:1000'],
        ]);
        try{

            $selectedLanguage = $this->resolveLanguageName($validated['language']);

            $textForSpeech = $this->resolveTextForSpeech($validated['text'], $validated['language'], $selectedLanguage);

            $audioBuilder = Audio::of($textForSpeech);

            if($validated['voice_type'] === 'male') {
                $audioBuilder->male();
            } elseif (
                $validated['voice_type'] === 'custom' &&
                !empty($validated['custom_voice'])
            ) {
                $audioBuilder->voice($validated['custom_voice']);
            } else {
                $audioBuilder->female();
            }

            $instructionParts = [
                "Speak naturally and clearly in {$selectedLanguage}.",
            ];
            if(!empty($validated['speaking_instructions'])) {
                $instructionParts[] = $validated['speaking_instructions'];
            }

            $finalInstructions = implode(' ', $instructionParts);

            $audioBuilder->instructions($finalInstructions);

            $audioResponse = $audioBuilder->generate();

            $rawAudioContent = (string) $audioResponse;

            $fileName = 'ai-audio/' . now()->format('Ymd_His') . '_' . Str::uuid() . '.mp3';

            Storage::disk('public')->put($fileName, $rawAudioContent);

            $audioUrl = Storage::disk('public')->url($fileName); 

            return  back()->with('tts_result', [
                'url' => $audioUrl,
                'path' => $fileName,
                'text' => $validated['text'],
                'generated_text' => $textForSpeech,
                'voice_type' => $validated['voice_type'],
                'language' => $selectedLanguage,
                'speaking_instructions' => $finalInstructions,
            ]);

        }
        catch(\Throwable $e)
        {
            return back()
                ->withInput()
                ->with('error', 'Speech generation failed: ' . $e->getMessage());
        }
   }

   protected function resolveLanguageName(string $languageCode): string
    {
        return [
            'en' => 'English',
            'hi' => 'Hindi',
            'te' => 'Telugu',
        ][$languageCode] ?? 'English';
    }

    protected function resolveTextForSpeech(
        string $text,
        string $languageCode,
        string $selectedLanguage,
    ): string {
        if ($languageCode === 'en') {
            return $text;
        }

        $translatedText = trim((string) agent(
            instructions: implode(' ', [
                'You translate text for text-to-speech output.',
                "Translate the user text into {$selectedLanguage}.",
                'Preserve meaning, tone, names, numbers, and punctuation naturally.',
                "If the text is already in {$selectedLanguage}, return it unchanged.",
                'Return only the translated text with no explanation, labels, or quotes.',
            ]),
        )->prompt($text));

        if ($translatedText === '') {
            throw new RuntimeException("Unable to translate text into {$selectedLanguage}.");
        }

        return $translatedText;
    }

}
