<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{
    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:pdf,jpg,png|max:5120'
        ]);

        $file = $request->file('file');

        $path = $file->store('uploads', 'public');

        return response()->json([
            'success' => true,
            'message' => 'File uploaded successfully.',
            'data' => [
                'path' => $path,
                'url' => Storage::disk('public')->url($path)
            ]
        ], 201);
    }
}