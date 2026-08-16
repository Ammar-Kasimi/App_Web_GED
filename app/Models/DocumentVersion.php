<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentVersion extends Model
{
    use HasFactory;

    protected $fillable = [
        'document_id',
        'edited_by',
        'version_number',
        'file_path',
        'original_name',
        'mime_type',
        'file_size',
    ];

    public function document()
    {
        return $this->belongsTo(Document::class);
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'edited_by');
    }
}
