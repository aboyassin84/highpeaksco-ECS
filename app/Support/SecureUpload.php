<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SecureUpload
{
    public const MAX_FILES = 8;

    public const MAX_KILOBYTES = 10240;

    public const ALLOWED_MIMES = [
        'application/pdf' => 'pdf',
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'application/msword' => 'doc',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
        'application/vnd.ms-excel' => 'xls',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => 'xlsx',
    ];

    public static function storeOne(UploadedFile $file, string $directory): array
    {
        if (! $file->isValid()) {
            throw ValidationException::withMessages([
                'file' => 'الملف لم يُرفع بشكل صحيح. حاول مرة أخرى.',
            ]);
        }

        $mime = (string) $file->getMimeType();
        if (! isset(self::ALLOWED_MIMES[$mime])) {
            throw ValidationException::withMessages([
                'file' => 'نوع الملف غير مسموح به. يُسمح بـ PDF والصور وWord وExcel فقط.',
            ]);
        }

        $original = $file->getClientOriginalName();
        if (preg_match('/\.(php|phtml|phar|js|html|htm|svg|exe|bat|cmd|sh)(\.|$)/i', $original)) {
            throw ValidationException::withMessages([
                'file' => 'اسم الملف يحتوي امتداداً غير مسموح به.',
            ]);
        }

        $extension = self::ALLOWED_MIMES[$mime];
        $safeName = Str::of(basename($original))
            ->replaceMatches('/[^\p{L}\p{N}\.\-_\s]/u', '_')
            ->limit(120)
            ->toString();

        $storedName = Str::uuid()->toString().'.'.$extension;
        $path = $file->storeAs($directory, $storedName, 'public');

        return [
            'file_path' => $path,
            'original_name' => $safeName !== '' ? $safeName : ('file.'.$extension),
            'mime_type' => $mime,
            'size' => $file->getSize(),
        ];
    }
}
