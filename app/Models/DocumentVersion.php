<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentVersion extends Model
{
    protected $fillable = [
        'document_id',
        'version_number',
        'file_path',
        'file_name',
        'file_size',
        'content',
        'word_count',
        'change_summary',
    ];

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }

    public function getFormattedSizeAttribute(): string
    {
        if ($this->file_size) {
            $bytes = $this->file_size;
            if ($bytes >= 1048576) {
                return number_format($bytes / 1048576, 2) . ' MB';
            } elseif ($bytes >= 1024) {
                return number_format($bytes / 1024, 1) . ' KB';
            }
            return $bytes . ' B';
        }

        if ($this->word_count > 0) {
            return $this->word_count . ' words';
        }

        return '0 KB';
    }
}
