<?php

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\ViewErrorBag;
use Laravel\Ai\Files\LocalImage;
use Laravel\Ai\Image;
use Symfony\Component\HttpFoundation\File\UploadedFile as SymfonyUploadedFile;

dataset('reference image filenames', [
    'jpg' => ['reference.jpg'],
    'jpeg' => ['reference.jpeg'],
]);

test('reference image uploads are converted to local image attachments for generation', function (string $filename) {
    Storage::fake('public');
    Image::fake();

    $storedPath = null;
    $referenceImage = UploadedFile::fake()->createWithContent(
        $filename,
        base64_decode('/9j/4AAQSkZJRgABAQAAAQABAAD/2wCEAAkGBxAQEBUQEBAVFRUVFRUVFRUVFRUVFRUVFRUXFhUVFRUYHSggGBolHRUVITEhJSkrLi4uFx8zODMsNygtLisBCgoKDg0OGxAQGi0fHyUtLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLf/AABEIAAEAAQMBIgACEQEDEQH/xAAXAAADAQAAAAAAAAAAAAAAAAAAAQID/8QAFBABAAAAAAAAAAAAAAAAAAAAAP/aAAwDAQACEAMQAAAByA//xAAXEAEBAQEAAAAAAAAAAAAAAAABEQAh/9oACAEBAAEFAk5P/8QAFBEBAAAAAAAAAAAAAAAAAAAAEP/aAAgBAwEBPwEf/8QAFBEBAAAAAAAAAAAAAAAAAAAAEP/aAAgBAgEBPwEf/8QAGhAAAgMBAQAAAAAAAAAAAAAAAQIAEQMhMf/aAAgBAQAGPwKjFh0r/8QAGhABAQADAQEAAAAAAAAAAAAAAREAITFBUf/aAAgBAQABPyF4mHslM4qkM3//2gAMAwEAAgADAAAAEP/EABQRAQAAAAAAAAAAAAAAAAAAABD/2gAIAQMBAT8QH//EABQRAQAAAAAAAAAAAAAAAAAAABD/2gAIAQIBAT8QH//EABwQAQACAgMBAAAAAAAAAAAAAAEAESExQVFhcf/aAAgBAQABPxA1Li0UVIg7xMjKPAqDVQ6r/9k='),
    );

    $response = $this->from('/ai-media-demo')->post(route('ai.media.image'), [
        'prompt' => 'A castle at sunrise',
        'style' => 'Painterly.',
        'size' => 'square',
        'reference_image' => $referenceImage,
    ]);

    $response->assertRedirect('/ai-media-demo');
    $response->assertSessionMissing('error');
    $response->assertSessionHas('image_result', function (array $imageResult) use (&$storedPath) {
        $storedPath = $imageResult['path'];

        return $imageResult['prompt'] === "A castle at sunrise\n\n Style Instruction:Painterly."
            && str_starts_with($imageResult['path'], 'ai-image/')
            && str_ends_with($imageResult['path'], '.png');
    });

    expect($storedPath)->not->toBeNull();

    Storage::disk('public')->assertExists($storedPath);

    Image::assertGenerated(function ($prompt) {
        $attachment = $prompt->attachments->sole();

        return $attachment instanceof LocalImage
            && in_array($attachment->name(), ['reference.jpg', 'reference.jpeg'], true)
            && $attachment->mimeType() === 'image/jpeg';
    });
})->with('reference image filenames');

test('invalid reference image uploads show the underlying upload error', function () {
    $path = tempnam(sys_get_temp_dir(), 'jpg');

    file_put_contents($path, 'not-an-image');

    $invalidReferenceImage = UploadedFile::createFromBase(
        new SymfonyUploadedFile(
            $path,
            'too-large.jpg',
            'image/jpeg',
            UPLOAD_ERR_INI_SIZE,
            true,
        ),
        true,
    );

    $response = $this->from('/ai-media-demo')->post(route('ai.media.image'), [
        'prompt' => 'A castle at sunrise',
        'style' => 'Painterly.',
        'size' => 'square',
        'reference_image' => $invalidReferenceImage,
    ]);

    $response->assertRedirect('/ai-media-demo');
    $response->assertSessionHas('errors', function (ViewErrorBag $errors) {
        return str_contains(
            $errors->first('reference_image'),
            'exceeds your upload_max_filesize ini directive',
        );
    });
});
