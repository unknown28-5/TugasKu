<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Assignment extends Model
{
    // user_id sengaja tidak dimasukkan: diisi otomatis lewat relasi user
    protected $fillable = [
        'course_name',
        'title',
        'lecturer',
        'description',
        'deadline',
        'priority',
        'document_path',
        'document_name',
        'images',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'deadline' => 'datetime',
            'completed_at' => 'datetime',
            'images' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getIsDoneAttribute(): bool
    {
        return $this->completed_at !== null;
    }

    public function getIsOverdueAttribute(): bool
    {
        return ! $this->is_done && $this->deadline->isPast();
    }

        // Selesai, tapi dikumpulkan setelah deadline (tetap diterima)
    public function getIsLateAcceptedAttribute(): bool
    {
        return $this->is_done && $this->completed_at->gt($this->deadline);
    }

    // Warna prioritas: tinggi merah, sedang kuning, rendah biru
    public function getPriorityClassAttribute(): string
    {
        return match ($this->priority) {
            'tinggi' => 'badge-error',
            'sedang' => 'badge-warning',
            default => 'badge-info',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        if ($this->is_late_accepted) {
            return 'Diterima';
        }

        if ($this->is_done) {
            return 'Selesai';
        }

        return $this->is_overdue ? 'Terlambat' : 'Belum selesai';
    }

    public function getStatusClassAttribute(): string
    {
        if ($this->is_late_accepted) {
            return 'badge-warning';
        }

        if ($this->is_done) {
            return 'badge-success';
        }

        return $this->is_overdue ? 'badge-error' : 'badge-neutral';
    }

    // Warna garis tepi kartu mengikuti status
    public function getStatusBorderClassAttribute(): string
    {
        if ($this->is_late_accepted) {
            return 'border-warning';
        }

        if ($this->is_done) {
            return 'border-success';
        }

        return $this->is_overdue ? 'border-error' : 'border-base-content/30';
    }

    // Warna ikon bulat prioritas
    public function getPriorityDotClassAttribute(): string
    {
        return match ($this->priority) {
            'tinggi' => 'bg-error text-error-content',
            'sedang' => 'bg-warning text-warning-content',
            default => 'bg-info text-info-content',
        };
    }

    // Apakah dokumen lampiran berformat PDF (hanya PDF yang bisa dipratinjau)
    public function getDocumentIsPdfAttribute(): bool
    {
        return $this->document_name !== null
            && strtolower(pathinfo($this->document_name, PATHINFO_EXTENSION)) === 'pdf';
    }

        public function getHasAttachmentsAttribute(): bool
    {
        return $this->document_path !== null || ! empty($this->images);
    }

    // Contoh hasil: "Dokumen · 2 foto"
    public function getAttachmentLabelAttribute(): string
    {
        $parts = [];

        if ($this->document_path) {
            $parts[] = 'Dokumen';
        }

        if (! empty($this->images)) {
            $parts[] = count($this->images) . ' foto';
        }

        return implode(' · ', $parts);
    }

    // Data untuk jendela pratinjau
    public function getPreviewDataAttribute(): array
    {
        return [
            'title' => $this->title,
            'course' => $this->course_name,
            'image' => ! empty($this->images) ? route('assignments.image', [$this, 0]) : null,
            'imageCount' => count($this->images ?? []),
            'document' => $this->document_path ? route('assignments.document', $this) : null,
            'documentName' => $this->document_name,
            'isPdf' => $this->document_is_pdf,
            'detail' => route('assignments.show', $this),
        ];
    }
}