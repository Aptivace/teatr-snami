<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;

abstract class Controller
{
    protected function storeUpload(UploadedFile $file, string $folder, string $field): string
    {
        $path = $file->store($folder, 'public');
        if (!$path) {
            throw ValidationException::withMessages([
                $field => 'Не удалось сохранить файл. Проверьте свободное место и права доступа к хранилищу.',
            ]);
        }

        return $path;
    }

    protected function adminSaved(string $path, string $message): JsonResponse|RedirectResponse
    {
        session()->flash('success', $message);

        return request()->expectsJson()
            ? response()->json(['redirect' => $path])
            : redirect($path);
    }
}
