<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UploadController extends Controller
{
    use ApiResponse;

    private const DEFAULT_FOLDER = 'fotos';
    private const MAX_FILE_SIZE = 5120; // 5MB
    private const MSG_ARCHIVO_SUBIDO = 'Archivo subido exitosamente';
    private const MSG_ARCHIVO_ELIMINADO = 'Archivo eliminado exitosamente';
    private const MSG_ARCHIVO_NO_EXISTE = 'El archivo no existe';
    private const MSG_ERROR_SUBIR = 'Error al subir el archivo: ';
    private const MSG_ERROR_ELIMINAR = 'Error al eliminar el archivo: ';

    /**
     * Sube un archivo al servidor
     */
    public function upload(Request $request): JsonResponse
    {
        $request->validate([
            'file' => 'required|file|mimes:jpg,jpeg,png,webp|max:' . self::MAX_FILE_SIZE,
            'folder' => 'sometimes|string|max:50',
        ]);

        try {
            $file = $request->file('file');
            $folder = $this->sanitizeFolder($request->input('folder', self::DEFAULT_FOLDER));
            $fileName = $this->generateFileName($file);
            $path = $file->storeAs($folder, $fileName, 'public');
            $url = Storage::disk('public')->url($path);
            
            return $this->successResponse([
                'url' => $url,
                'path' => $path,
                'filename' => $fileName,
            ], self::MSG_ARCHIVO_SUBIDO);
        } catch (\Exception $e) {
            return $this->errorResponse(self::MSG_ERROR_SUBIR . $e->getMessage(), 500);
        }
    }

    /**
     * Elimina un archivo del servidor
     */
    public function delete(Request $request): JsonResponse
    {
        $request->validate([
            'path' => 'required|string',
        ]);

        try {
            $path = $this->sanitizePath($request->input('path'));
            
            if (!Storage::disk('public')->exists($path)) {
                return $this->errorResponse(self::MSG_ARCHIVO_NO_EXISTE, 404);
            }
            
            Storage::disk('public')->delete($path);
            
            return $this->successResponse(null, self::MSG_ARCHIVO_ELIMINADO);
        } catch (\Exception $e) {
            return $this->errorResponse(self::MSG_ERROR_ELIMINAR . $e->getMessage(), 500);
        }
    }

    /**
     * Sanitizar nombre de carpeta para prevenir path traversal
     */
    private function sanitizeFolder(string $folder): string
    {
        $folder = str_replace(['..', '/', '\\'], '', $folder);
        $folder = preg_replace('/[^a-zA-Z0-9_-]/', '', $folder);
        
        return empty($folder) ? self::DEFAULT_FOLDER : $folder;
    }

    /**
     * Sanitizar path para prevenir path traversal
     */
    private function sanitizePath(string $path): string
    {
        $path = str_replace('..', '', $path);
        return ltrim($path, '/');
    }

    /**
     * Generar nombre único para el archivo
     */
    private function generateFileName($file): string
    {
        $extension = $file->getClientOriginalExtension();
        return Str::uuid() . '.' . $extension;
    }
}

