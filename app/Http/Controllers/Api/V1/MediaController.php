<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreMediaRequest;
use Illuminate\Http\JsonResponse;

class MediaController extends Controller
{
    public function __invoke(StoreMediaRequest $request): JsonResponse
    {
        $image = $request->file('image');
        $dimensions = getimagesize($image->getRealPath());

        if ($dimensions === false) {
            abort(422, 'Unable to read image dimensions.');
        }

        [$width, $height] = $dimensions;
        $path = $image->store('portfolio', 'public');
        abort_if($path === false, 500, 'Unable to store image.');

        return response()->json(['data' => [
            'src' => '/storage/'.$path,
            'alt' => $request->validated('alt'),
            'caption' => $request->validated('caption'),
            'width' => $width,
            'height' => $height,
        ]], 201);
    }
}
