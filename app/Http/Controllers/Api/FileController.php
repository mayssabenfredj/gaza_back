<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileController extends Controller
{
    private function uploadsDirectory(): string
    {
        $configured = env('UPLOADS_PUBLIC_PATH');
        if (is_string($configured) && trim($configured) !== '') {
            return rtrim($configured, DIRECTORY_SEPARATOR);
        }

        return public_path('uploads');
    }

    /** Max upload size in kilobytes (Laravel `max` rule is in KB). */
    private const UPLOAD_MAX_KB = 10240; // 10 MB (dashboard / authenticated)

    private const PUBLIC_UPLOAD_MAX_KB = 3072; // 3 MB (anonymous forms)

    public function upload(Request $request)
    {
        $maxKb = self::UPLOAD_MAX_KB;
        $maxMb = (int) round($maxKb / 1024);

        $request->validate(
            ['file' => 'required|file|max:'.$maxKb],
            [
                'file.required' => 'Aucun fichier n’a été envoyé. Veuillez choisir une image. — No file was uploaded. Please choose an image.',
                'file.file' => 'Le fichier envoyé n’est pas valide. — The uploaded file is invalid.',
                'file.max' => "L’image dépasse la taille maximale autorisée ({$maxMb} Mo). Réduisez ou compressez l’image puis réessayez. — Image exceeds the maximum size ({$maxMb} MB). Compress or resize the image and try again.",
            ]
        );

        return $this->storeUploadedFile($request);
    }

    /**
     * Public upload endpoint used by anonymous forms (e.g. leave-a-review).
     * Same on-disk logic as `upload()` but adds a strict mime/size validation
     * to limit abuse since no authentication is required.
     */
    public function publicUpload(Request $request)
    {
        $maxKb = self::PUBLIC_UPLOAD_MAX_KB;
        $maxMb = (int) round($maxKb / 1024);

        $request->validate(
            [
                'file' => 'required|file|mimes:jpeg,jpg,png,webp,gif,pdf|max:'.$maxKb,
            ],
            [
                'file.required' => 'Aucun fichier n’a été envoyé. — No file was uploaded.',
                'file.mimes' => 'Formats acceptés : JPEG, PNG, WEBP, GIF, PDF. — Allowed: JPEG, PNG, WEBP, GIF, PDF.',
                'file.max' => "Le fichier est trop lourd (maximum {$maxMb} Mo pour les envois publics). — File is too large ({$maxMb} MB max for public uploads).",
            ]
        );

        return $this->storeUploadedFile($request);
    }

    private function storeUploadedFile(Request $request)
    {
        // Store directly in public/uploads so files are accessible without storage:link on shared hosting.
        $directory = $this->uploadsDirectory();
        if (!is_dir($directory) && !@mkdir($directory, 0755, true) && !is_dir($directory)) {
            throw new HttpResponseException(response()->json([
                'message' => 'Unable to create uploads directory in public path.',
            ], 500));
        }

        $file = $request->file('file');
        $originalName = $file->getClientOriginalName();
        $mimeType = $file->getClientMimeType();
        $size = $file->getSize();
        $extension = $file->getClientOriginalExtension();
        $filename = Str::random(40).($extension ? '.'.$extension : '');
        $file->move($directory, $filename);

        return [
            'originalName' => $originalName,
            'mimeType' => $mimeType,
            'size' => $size,
            'path' => '/uploads/'.$filename,
        ];
    }

    public function delete(Request $request)
    {
        $path = ltrim((string) $request->query('path'), '/');
        if (!$path) {
            return ['success' => true];
        }

        if (str_starts_with($path, 'uploads/')) {
            $fullPath = rtrim($this->uploadsDirectory(), DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR.basename($path);
            if (is_file($fullPath)) {
                @unlink($fullPath);
            }
            return ['success' => true];
        }

        // Backward compatibility for old /storage/uploads paths.
        if (str_starts_with($path, 'storage/')) {
            $path = substr($path, 8);
        }
        Storage::disk('public')->delete($path);
        return ['success' => true];
    }
}
