<?php

namespace App\Http\Controllers;

use App\Http\Requests\ImageRequest;
use Illuminate\Support\Facades\Storage;

class ImageController extends Controller
{
    public function store(ImageRequest $request)
    {
        $image = $request->file('image')->store('', 'public');

        return response()->json([
            'path' => Storage::disk('public')->url($image),
        ]);
    }
}
