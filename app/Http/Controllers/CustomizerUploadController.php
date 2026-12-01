<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CustomizerUploadController extends Controller
{
    public function upload(Request $request)
    {
        try {
            $request->validate([
                'image' => 'required|file|image|max:10240', // Hasta 10MB
            ]);

            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension() ?: 'jpg';
            $filename = 'hero_' . time() . '_' . uniqid() . '.' . strtolower($extension);

            $targetDir = public_path('storage/customizer');
            if (!file_exists($targetDir)) {
                mkdir($targetDir, 0755, true);
            }

            // Mover archivo usando método nativo de subida para máxima compatibilidad
            $file->move($targetDir, $filename);

            return response()->json([
                'success' => true,
                'url' => asset('storage/customizer/' . $filename),
            ]);
        } catch (\Throwable $e) {
            Log::error('Customizer upload failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
