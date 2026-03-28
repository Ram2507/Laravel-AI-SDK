<?php

namespace App\Http\Controllers;
use Illuminate\Validation\Rules\File;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Laravel\Ai\Transcription;
use function Laravel\Ai\agent;
use Illuminate\Support\Facades\Validator;
class SpeechToText extends Controller
{
    public function index()
    {
        return view("speech-to-text");
    }

    public function transcribeAudio(Request $request)
    {
        $validated = Validator::make($request->all(), [
            'audio' => [
                'required',
                File::types(['mp3', 'wav', 'm4a', 'webm', 'ogg', 'mpeg', 'mpga'])
                    ->extensions(['mp3', 'wav', 'm4a', 'webm', 'ogg', 'mpeg', 'mpga'])
                    ->max(25 * 1024),
            ],
            'diarize' => ['nullable', 'boolean'],
            'cleanup_prompt' => ['nullable', 'string', 'max:1500'],
        ], [
            'audio.required' => 'Please upload an audio file to transcribe.',
            'audio.max' => 'The audio file must not be larger than 25 MB.',
            'audio.mimes' => 'Please upload an audio file only (MP3, WAV, M4A, WEBM, OGG, MPEG, or MPGA). Video files are not supported here.',
            'audio.extensions' => 'Please upload an audio file only (MP3, WAV, M4A, WEBM, OGG, MPEG, or MPGA). Video files are not supported here.',
        ])->validate();

        $audioFile = $request->file('audio');

        $diarize = $request->boolean('diarize');

        $cleanupPrompt = trim((string) ($validated['cleanup_prompt'] ?? ''));

        if(! $audioFile instanceof UploadedFile) {
            return back()
                ->withInput()
                ->withErrors(['audio' => 'Please upload a valid audio file to transcribe.']);
        }

        try{

           $transcription = Transcription::fromUpload($audioFile)
                ->diarize($diarize)
                ->timeout(120)
                ->generate();

            $rawTranscript = trim((string) $transcription);

            $finalOutput = $this->resolveFinalOutput($rawTranscript, $cleanupPrompt);

            $sttResult =  [
                'file_name' => $audioFile->getClientOriginalName(),
                'diarize_enabled' => $diarize,
                'cleanup_prompt' => $cleanupPrompt,
                'raw_transcript' => $rawTranscript,
                'final_output' => $finalOutput,
                'segments' => $transcription->segments
                    ->map(fn ($segment) => $segment->toArray())
                    ->values()
                    ->all(),
            ];
            return back()->with('stt_result', $sttResult);
        }catch(\Throwable $e){
            return back()
                ->withInput()
                ->with('error', 'Transcription failed: ' . $e->getMessage());
        }
    }

    protected function resolveFinalOutput(string $rawTranscript, string $cleanupPrompt):string{

        if ($cleanupPrompt === '' || $rawTranscript === '') {
            return $rawTranscript;
        }

        $finalOutput = trim((string) agent(
            instructions: implode(' ', [
                'You post-process speech-to-text transcripts.',
                'Apply the user request to the transcript.',
                'Preserve names, numbers, and factual meaning unless the request explicitly asks for a rewrite.',
                'Return only the transformed output with no title, explanation, or markdown fences.',
            ]),
        )->prompt(implode("\n\n", [
            "Post-processing request:\n{$cleanupPrompt}",
            "Transcript:\n{$rawTranscript}",
        ])));

        return $finalOutput !== '' ? $finalOutput : $rawTranscript;

    }
}
