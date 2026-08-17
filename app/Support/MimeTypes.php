<?php

namespace App\Support;

class MimeTypes
{
    protected static array $labels = [
        'application/pdf' => 'PDF',
        'application/msword' => 'DOC',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'DOCX',
        'application/vnd.ms-excel' => 'XLS',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => 'XLSX',
        'image/png' => 'PNG',
        'image/jpeg' => 'JPG',
        'image/jpg' => 'JPG',
    ];

    // Returns a short, human-readable label for a stored MIME type.
    // Falls back to "FICHIER" for anything not in the map above.
    public static function label(?string $mime): string
    {
        return self::$labels[$mime] ?? 'FICHIER';
    }
}
