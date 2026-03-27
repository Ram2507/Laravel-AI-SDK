<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\File;
use Laravel\Ai\Image;
use Laravel\Ai\Files\Image as AiImageFile;

class MediaDemoController extends Controller
{
    public function index()
    {
        return view("media-demo");
    }

    public function generateImage(Request $request)
    {
        if ($uploadError = $this->referenceImageUploadError($request)) {
            return back()->withInput()->withErrors([
                'reference_image' => $uploadError,
            ]);
        }

         $validated = Validator::make($request->all(), [
            'prompt' => ['required', 'string', 'max:1500'],
            'style' => ['nullable', 'string', 'max:1000'],
            'size' => ['required', 'in:square,portrait,landscape'],
            'reference_image' => [
                'nullable',
                File::image()
                    ->types(['jpg', 'jpeg', 'png', 'gif', 'webp'])
                    ->extensions(['jpg', 'jpeg', 'png', 'gif', 'webp'])
                    ->max(10240),
            ],
        ], [
            'reference_image.max' => 'The reference image must not be larger than 10 MB.',
            'reference_image.image' => 'The reference image must be a valid JPG, JPEG, PNG, GIF, or WEBP image.',
            'reference_image.mimes' => 'The reference image must be a JPG, JPEG, PNG, GIF, or WEBP file.',
            'reference_image.extensions' => 'The reference image must use a JPG, JPEG, PNG, GIF, or WEBP extension.',
        ])->validate();

        try{

            $finalPrompt = trim($validated['prompt']);
            if(!empty($validated['style'])){
                $finalPrompt .= "\n\n Style Instruction:".$validated['style'];
            }
            
            $imageBuilder = Image::of($finalPrompt)->quality("high")->timeout(120);

            if($validated['size'] === 'portrait'){
                $imageBuilder->portrait();
            }else if($validated['size'] === 'landscape'){
                 $imageBuilder->landscape();
            }else{
                 $imageBuilder->square();
            }
            if ($request->hasFile('reference_image')) {
                $referenceImage = $request->file('reference_image');

                $imageBuilder->attachments([
                    AiImageFile::fromPath(
                        $referenceImage->getPathname(),
                        $referenceImage->getClientMimeType(),
                    )->as($referenceImage->getClientOriginalName()),
                ]);
            }

             $imageResponse = $imageBuilder->generate();

            $rawImageContent = (string)$imageResponse;

             $filename = 'ai-image/'.now()->format("Ymd_his")."_".Str::uuid().'.png';

            Storage::disk("public")->put($filename, $rawImageContent);

            $imageUrl = Storage::disk("public")->url($filename);

            return back()->with("image_result", [
                'url' => $imageUrl,
                'path' => $filename,
                'prompt' => $finalPrompt
            ]);   


        }catch(\Throwable $e){
            return back()->withInput()->with("error", "Image Generation Failed:".$e->getMessage());
        }
    }

    protected function referenceImageUploadError(Request $request): ?string
    {
        $referenceImage = $request->file('reference_image');

        if (! $referenceImage instanceof UploadedFile || $referenceImage->isValid()) {
            return null;
        }

        Log::warning('Reference image upload failed.', [
            'name' => $referenceImage->getClientOriginalName(),
            'client_mime_type' => $referenceImage->getClientMimeType(),
            'error_code' => $referenceImage->getError(),
            'error_message' => $referenceImage->getErrorMessage(),
        ]);

        return $referenceImage->getErrorMessage();
    }
}
